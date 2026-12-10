<?php

namespace App\Services;

use App\Domain\Jenis;
use App\Domain\Peran;
use App\Models\PermintaanModel;
use App\Models\CatatanProgresModel;
use App\Models\PerangkatDaerahModel;
use App\Models\RiwayatStatusModel;
use App\Models\UserModel;

class PermintaanService
{
    // Aturan validasi form, dipakai web dan API
    public static function aturan(): array
    {
        return [
            'judul'          => 'required|max_length[200]',
            'jenis'          => 'required|in_list[' . implode(',', Jenis::DAFTAR) . ']',
            'deskripsi'      => 'required',
            'target_tanggal' => 'required|valid_date[Y-m-d]',
        ];
    }

    public static function pesan(): array
    {
        return [
            'judul'          => ['required' => 'Judul wajib diisi.', 'max_length' => 'Judul maksimal 200 karakter.'],
            'jenis'          => ['required' => 'Jenis wajib dipilih.', 'in_list' => 'Jenis tidak valid.'],
            'deskripsi'      => ['required' => 'Deskripsi wajib diisi.'],
            'target_tanggal' => ['required' => 'Target tanggal wajib diisi.', 'valid_date' => 'Format tanggal tidak valid.'],
        ];
    }

    public function buat(array $user, array $data): int
    {
        if ($user['peran'] !== Peran::OPERATOR) {
            throw new StatusException('Hanya operator yang dapat mengajukan permintaan.', 403);
        }

        $db = db_connect();
        $db->transStart();

        $sekarang = date('Y-m-d H:i:s');
        $model = new PermintaanModel();
        $model->insert([
            'nomor'               => $this->buatNomor(),
            'judul'               => $data['judul'],
            'jenis'               => $data['jenis'],
            'deskripsi'           => $data['deskripsi'],
            'target_tanggal'      => $data['target_tanggal'],
            'status'              => 'diajukan',
            'perangkat_daerah_id' => $user['perangkat_daerah_id'],
            'pemohon_id'          => $user['id'],
        ]);
        $id = (int) $model->getInsertID();

        (new RiwayatStatusModel())->insert([
            'permintaan_id' => $id,
            'status_dari'   => null,
            'status_ke'     => 'diajukan',
            'user_id'       => $user['id'],
            'catatan'       => 'Permintaan diajukan.',
            'waktu'         => $sekarang,
        ]);

        $galat = json_encode([$db->error(), $model->errors()]);
        $db->transComplete();
        if (! $db->transStatus()) {
            throw new StatusException('Gagal menyimpan permintaan. ' . $galat, 500);
        }

        return $id;
    }

    // 404 bila tidak ada, 403 bila ada tetapi di luar hak akses
    public function ambil(int $id, array $user): array
    {
        if (! (new PermintaanModel())->find($id)) {
            throw new StatusException('Permintaan tidak ditemukan.', 404);
        }
        $row = (new PermintaanModel())->forUser($user)->find($id);
        if (! $row) {
            throw new StatusException('Anda tidak berhak mengakses permintaan ini.', 403);
        }

        return $row;
    }

    public function ubah(int $id, array $user, array $data): void
    {
        $this->cekMilikOperator($id, $user);
        // hanya 4 kolom ini yang boleh diubah, status dan prioritas tidak bisa disisipkan
        $bersih = array_intersect_key($data, array_flip(['judul', 'jenis', 'deskripsi', 'target_tanggal']));
        (new PermintaanModel())->update($id, $bersih);
    }

    public function hapus(int $id, array $user): void
    {
        $this->cekMilikOperator($id, $user);
        // riwayat dan lampiran ikut terhapus oleh ON DELETE CASCADE
        (new PermintaanModel())->delete($id);
    }

    public function cekMilikOperator(int $id, array $user): void
    {
        $row = $this->ambil($id, $user);
        if ($user['peran'] !== Peran::OPERATOR || (int) $row['pemohon_id'] !== (int) $user['id']) {
            throw new StatusException('Hanya pemohon yang dapat mengubah atau menghapus permintaan ini.', 403);
        }
        if ($row['status'] !== 'diajukan') {
            throw new StatusException('Permintaan yang sudah diproses tidak dapat diubah atau dihapus.', 422);
        }
    }

    // Harus dipanggil di dalam transaksi: baris dikunci supaya nomor tidak kembar
    private function buatNomor(): string
    {
        $db = db_connect();
        $tahun = (int) date('Y');

        $db->query('INSERT INTO penomoran (tahun, nomor_terakhir) VALUES (?, 0) ON DUPLICATE KEY UPDATE tahun = tahun', [$tahun]);
        $baris = $db->query('SELECT nomor_terakhir FROM penomoran WHERE tahun = ? FOR UPDATE', [$tahun])->getRowArray();
        $nomor = (int) $baris['nomor_terakhir'] + 1;
        $db->query('UPDATE penomoran SET nomor_terakhir = ? WHERE tahun = ?', [$nomor, $tahun]);

        return sprintf('REQ-%d-%04d', $tahun, $nomor);
    }

    // Semua data untuk halaman/endpoint detail. Hak akses dicek di ambil() (403/404).
    public function detailLengkap(int $id, array $user): array
    {
        $p = $this->ambil($id, $user);

        $users = new UserModel();
        $namaUser = static fn ($uid) => $uid ? ($users->select('nama')->find((int) $uid)['nama'] ?? '-') : '-';

        $developers = [];
        if ($user['peran'] === \App\Domain\Peran::ADMIN) {
            $developers = (new UserModel())->select('id, nama')->where('peran', 'developer')->where('is_active', 1)->findAll();
        }

        return [
            'p'             => $p,
            'pd'            => (new PerangkatDaerahModel())->find($p['perangkat_daerah_id'])['nama'] ?? '-',
            'pemohon'       => $namaUser($p['pemohon_id']),
            'developer'     => $namaUser($p['developer_id']),
            'riwayat'       => (new RiwayatStatusModel())->untukPermintaan($id),
            'progres'       => (new CatatanProgresModel())->untukPermintaan($id),
            'lampiran'      => (new LampiranService())->daftar($id),
            'developers'    => $developers,
            'opsiPrioritas' => \App\Domain\Status::PRIORITAS
                ? (new UserModel())->select('id, nama')->where('peran', 'developer')->where('is_active', 1)->findAll()
                : [],
        ];
    }
}