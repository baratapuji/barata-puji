<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Domain\Peran;
use App\Domain\Status;
use App\Models\PermintaanModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    protected $helpers = ['url', 'tampilan'];

    public function index()
    {
        $user = (new UserModel())->find((int) session('user_id'));

        // forUser(): admin semua, developer yang ditugaskan, operator perangkat daerahnya
        $hitung = array_column(
            (new PermintaanModel())->forUser($user)->select('status, COUNT(*) AS jumlah')->groupBy('status')->findAll(),
            'jumlah',
            'status'
        );
        $perStatus = [];
        foreach (Status::SEMUA as $s) {
            $perStatus[$s] = (int) ($hitung[$s] ?? 0);
        }

        $data = [
            'judul'        => 'Dashboard',
            'perStatus'    => $perStatus,
            'total'        => array_sum($perStatus),
            'perPd'        => [],
            'perPrioritas' => [],
        ];

        if ($user['peran'] === Peran::ADMIN) {
            $db = db_connect();

            $data['perPd'] = $db->table('perangkat_daerah pd')
                ->select('pd.nama, COUNT(p.id) AS jumlah')
                ->join('permintaan p', 'p.perangkat_daerah_id = pd.id', 'left')
                ->groupBy('pd.id, pd.nama')
                ->orderBy('pd.nama')
                ->get()->getResultArray();

            $baris = array_column(
                $db->table('permintaan')->select('prioritas, COUNT(*) AS jumlah')->groupBy('prioritas')->get()->getResultArray(),
                'jumlah',
                'prioritas'
            );
            foreach (Status::PRIORITAS as $pr) {
                $data['perPrioritas'][ucfirst($pr)] = (int) ($baris[$pr] ?? 0);
            }
            // permintaan yang belum diberi prioritas (prioritas NULL)
            $data['perPrioritas']['Belum ditetapkan'] = (int) ($baris[''] ?? 0);
        }

        return view('dashboard/index', $data);
    }
}