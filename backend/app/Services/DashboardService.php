<?php

namespace App\Services;

use App\Domain\Peran;
use App\Domain\Status;
use App\Models\PermintaanModel;

class DashboardService
{
    public function ringkasan(array $user): array
    {
        $perStatus = $this->perStatus($user);

        $data = [
            'perStatus'    => $perStatus,
            'total'        => array_sum($perStatus),
            'perPd'        => [],
            'perPrioritas' => [],
        ];

        if ($user['peran'] === Peran::ADMIN) {
            $data['perPd'] = $this->perPerangkatDaerah();
            $data['perPrioritas'] = $this->perPrioritas();
        }

        return $data;
    }

    // forUser(): admin semua, developer yang ditugaskan, operator perangkat daerahnya
    private function perStatus(array $user): array
    {
        $hitung = array_column(
            (new PermintaanModel())->forUser($user)->select('status, COUNT(*) AS jumlah')->groupBy('status')->findAll(),
            'jumlah',
            'status'
        );

        $hasil = [];
        foreach (Status::SEMUA as $s) {
            $hasil[$s] = (int) ($hitung[$s] ?? 0);
        }

        return $hasil;
    }

    private function perPerangkatDaerah(): array
    {
        return db_connect()->table('perangkat_daerah pd')
            ->select('pd.nama, COUNT(p.id) AS jumlah')
            ->join('permintaan p', 'p.perangkat_daerah_id = pd.id', 'left')
            ->groupBy('pd.id, pd.nama')
            ->orderBy('pd.nama')
            ->get()->getResultArray();
    }

    private function perPrioritas(): array
    {
        $baris = array_column(
            db_connect()->table('permintaan')->select('prioritas, COUNT(*) AS jumlah')->groupBy('prioritas')->get()->getResultArray(),
            'jumlah',
            'prioritas'
        );

        $hasil = [];
        foreach (Status::PRIORITAS as $pr) {
            $hasil[ucfirst($pr)] = (int) ($baris[$pr] ?? 0);
        }
        // prioritas NULL muncul sebagai kunci '' pada array_column
        $hasil['Belum ditetapkan'] = (int) ($baris[''] ?? 0);

        return $hasil;
    }
}