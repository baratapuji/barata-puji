<?php

namespace App\Commands;

use App\Services\StatusException;
use App\Services\StatusService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TesStatus extends BaseCommand
{
    protected $group = 'Tes';
    protected $name = 'tes:status';
    protected $description = 'Menguji aturan status tanpa mengubah data';

    public function run(array $params)
    {
        $db = db_connect();
        $u = array_column($db->table('users')->get()->getResultArray(), null, 'username');
        $id = (int) $db->table('permintaan')->where('status', 'diajukan')->get()->getRowArray()['id'];
        $setuju = ['prioritas' => 'tinggi', 'developer_id' => $u['dev1']['id']];

        // [harapan, status tujuan, akun, data]
        $kasus = [
            [422, 'selesai', 'admin', []],
            [403, 'diverifikasi', 'operator.dinas', []],
            [422, 'ditolak', 'admin', []],
            [200, 'diverifikasi', 'admin', []],
            [422, 'disetujui', 'admin', []],
            [200, 'disetujui', 'admin', $setuju],
            [403, 'dikerjakan', 'dev2', []],
            [200, 'dikerjakan', 'dev1', []],
            [422, 'selesai', 'dev1', []],
            [200, 'selesai', 'dev1', ['catatan' => 'Sudah diserahkan.']],
        ];

        $db->transBegin();
        foreach ($kasus as [$harapan, $ke, $akun, $data]) {
            try {
                (new StatusService())->ubahStatus($id, $ke, $u[$akun], $data);
                $hasil = 200;
            } catch (StatusException $e) {
                $hasil = $e->getCode();
            }
            CLI::write(($hasil === $harapan ? 'LOLOS ' : 'GAGAL ') . "$akun -> $ke ($hasil)");
        }
        $db->transRollback(); // data kembali seperti semula
    }
}