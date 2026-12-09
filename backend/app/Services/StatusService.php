<?php

namespace App\Services;

use App\Domain\Peran;
use App\Domain\Status;
use App\Models\PermintaanModel;
use App\Models\RiwayatStatusModel;
use App\Models\UserModel;

class StatusService
{
    public function ubahStatus(int $id, string $ke, array $user, array $data = []): void
    {
        $permintaan = (new PermintaanModel())->find($id);
        if (! $permintaan) {
            throw new StatusException('Permintaan tidak ditemukan.', 404);
        }

        // developer hanya boleh menyentuh tugasnya sendiri
        if ($user['peran'] === Peran::DEVELOPER && (int) $permintaan['developer_id'] !== (int) $user['id']) {
            throw new StatusException('Permintaan ini bukan tugas Anda.', 403);
        }

        $dari = $permintaan['status'];
        $peran = Status::ATURAN[$dari][$ke] ?? null;
        if ($peran === null) {
            throw new StatusException("Status $dari tidak bisa diubah menjadi $ke.", 422);
        }
        if ($user['peran'] !== $peran) {
            throw new StatusException('Anda tidak berhak mengubah status ini.', 403);
        }

        $catatan = trim($data['catatan'] ?? '');
        $sekarang = date('Y-m-d H:i:s');
        $ubah = ['status' => $ke, 'updated_at' => $sekarang];

        if (in_array($ke, ['ditolak', 'selesai'], true) && $catatan === '') {
            throw new StatusException('Data belum lengkap.', 422, ['catatan' => 'Catatan wajib diisi.']);
        }
        if ($ke === 'disetujui') {
            $ubah += $this->cekPersetujuan($data);
        }
        if ($ke !== 'ditolak') {
            $ubah[$ke . '_at'] = $sekarang;
        }

        $db = db_connect();
        $db->transStart();

        // syarat status lama mencegah dua orang mengubah bersamaan
        $db->table('permintaan')->where('id', $id)->where('status', $dari)->update($ubah);
        if ($db->affectedRows() !== 1) {
            $db->transRollback();
            throw new StatusException('Status sudah berubah, muat ulang halaman.', 422);
        }
        (new RiwayatStatusModel())->insert([
            'permintaan_id' => $id,
            'status_dari'   => $dari,
            'status_ke'     => $ke,
            'user_id'       => $user['id'],
            'catatan'       => $catatan ?: null,
            'waktu'         => $sekarang,
        ]);

        $db->transComplete();
        if (! $db->transStatus()) {
            throw new StatusException('Gagal menyimpan perubahan.', 500);
        }
    }

    private function cekPersetujuan(array $data): array
    {
        $errors = [];
        if (! in_array($data['prioritas'] ?? '', Status::PRIORITAS, true)) {
            $errors['prioritas'] = 'Pilih prioritas.';
        }
        $dev = (new UserModel())->where('peran', Peran::DEVELOPER)->where('is_active', 1)
            ->where('id', (int) ($data['developer_id'] ?? 0))->first();
        if (! $dev) {
            $errors['developer_id'] = 'Pilih developer yang aktif.';
        }
        if ($errors) {
            throw new StatusException('Data belum lengkap.', 422, $errors);
        }

        return ['prioritas' => $data['prioritas'], 'developer_id' => $dev['id']];
    }
}