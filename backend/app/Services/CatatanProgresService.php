<?php

namespace App\Services;

use App\Domain\Peran;
use App\Models\CatatanProgresModel;

class CatatanProgresService
{
    // Catatan progres tidak mengubah status, jadi tidak masuk riwayat_status
    public function tambah(int $permintaanId, array $user, string $isi): void
    {
        $p = (new PermintaanService())->ambil($permintaanId, $user); // developer lain: 403

        if ($user['peran'] !== Peran::DEVELOPER) {
            throw new StatusException('Hanya developer yang dapat menambah catatan progres.', 403);
        }
        if ($p['status'] !== 'dikerjakan') {
            throw new StatusException('Catatan progres hanya dapat ditambahkan saat status Dikerjakan.', 422);
        }

        $isi = trim($isi);
        if ($isi === '') {
            throw new StatusException('Data belum lengkap.', 422, ['isi' => 'Catatan wajib diisi.']);
        }
        if (mb_strlen($isi) > 2000) {
            throw new StatusException('Data tidak valid.', 422, ['isi' => 'Catatan maksimal 2000 karakter.']);
        }

        (new CatatanProgresModel())->insert([
            'permintaan_id' => $permintaanId,
            'user_id'       => $user['id'],
            'isi'           => $isi,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}