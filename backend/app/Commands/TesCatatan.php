<?php

namespace App\Commands;

use App\Services\CatatanProgresService;
use App\Services\StatusException;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TesCatatan extends BaseCommand
{
    protected $group = 'Tes';
    protected $name = 'tes:catatan';
    protected $description = 'Menguji catatan progres tanpa mengubah data';

    public function run(array $params)
    {
        $db = db_connect();
        $rows = $db->table('users')->get()->getResultArray();
        $u = array_column($rows, null, 'username');
        $byId = array_column($rows, null, 'id');

        $kerja = $db->table('permintaan')->where('status', 'dikerjakan')->get()->getRowArray();
        $setuju = $db->table('permintaan')->where('status', 'disetujui')->get()->getRowArray();
        $dev = $byId[$kerja['developer_id']];
        $lain = $dev['username'] === 'dev1' ? $u['dev2'] : $u['dev1'];
        $svc = new CatatanProgresService();

        $cek = function (int $harapan, string $nama, callable $aksi) {
            $pesan = '';
            try {
                $aksi();
                $hasil = 200;
            } catch (StatusException $e) {
                $hasil = $e->getCode();
                $pesan = ' | ' . $e->getMessage();
            }
            CLI::write(($hasil === $harapan ? 'LOLOS ' : 'GAGAL ') . "$nama ($hasil)" . $pesan);
        };

        $db->transBegin();
        $cek(403, 'developer lain', fn () => $svc->tambah($kerja['id'], $lain, 'Catatan'));
        $cek(403, 'admin', fn () => $svc->tambah($kerja['id'], $u['admin'], 'Catatan'));
        $cek(403, 'operator', fn () => $svc->tambah($kerja['id'], $u['operator.dinas'], 'Catatan'));
        $cek(422, 'catatan kosong', fn () => $svc->tambah($kerja['id'], $dev, '   '));
        $cek(200, 'developer yang ditugaskan', fn () => $svc->tambah($kerja['id'], $dev, 'Modul login selesai.'));
        $cek(422, 'status masih disetujui', fn () => $svc->tambah($setuju['id'], $byId[$setuju['developer_id']], 'Catatan'));
        $db->transRollback();
    }
}