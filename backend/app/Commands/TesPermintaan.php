<?php

namespace App\Commands;

use App\Services\PermintaanService;
use App\Services\StatusException;
use App\Services\StatusService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TesPermintaan extends BaseCommand
{
    protected $group = 'Tes';
    protected $name = 'tes:permintaan';
    protected $description = 'Menguji CRUD dan hak akses permintaan tanpa mengubah data';

    public function run(array $params)
    {
        $db = db_connect();
        $u = array_column($db->table('users')->get()->getResultArray(), null, 'username');
        $svc = new PermintaanService();
        $data = ['judul' => 'Tes', 'jenis' => 'perbaikan_bug', 'deskripsi' => 'Uji', 'target_tanggal' => '2027-02-01'];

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

        $id = 0;
        $cek(403, 'admin tidak boleh membuat', fn () => $svc->buat($u['admin'], $data));
        $cek(200, 'operator.dinas membuat', function () use ($svc, $u, $data, &$id) {
            $id = $svc->buat($u['operator.dinas'], $data);
        });
        $nomor = $db->table('permintaan')->where('id', $id)->get()->getRowArray()['nomor'];
        CLI::write("Nomor otomatis: $nomor");

        $cek(404, 'ID tidak ada', fn () => $svc->ambil(999999, $u['admin']));
        $cek(403, 'operator PD lain membuka', fn () => $svc->ambil($id, $u['operator.kecamatan']));
        $cek(403, 'developer non-tugas membuka', fn () => $svc->ambil($id, $u['dev1']));
        $cek(200, 'admin membuka', fn () => $svc->ambil($id, $u['admin']));
        $cek(403, 'operator PD lain mengubah', fn () => $svc->ubah($id, $u['operator.kecamatan'], $data));
        $cek(200, 'pemohon mengubah', fn () => $svc->ubah($id, $u['operator.dinas'], ['judul' => 'Judul baru', 'status' => 'selesai']));

        $status = $db->table('permintaan')->where('id', $id)->get()->getRowArray()['status'];
        CLI::write(($status === 'diajukan' ? 'LOLOS ' : 'GAGAL ') . "status tidak bisa disisipkan lewat ubah ($status)");

        (new StatusService())->ubahStatus($id, 'diverifikasi', $u['admin']);
        $cek(422, 'ubah setelah diverifikasi', fn () => $svc->ubah($id, $u['operator.dinas'], $data));
        $cek(422, 'hapus setelah diverifikasi', fn () => $svc->hapus($id, $u['operator.dinas']));

        $id2 = $svc->buat($u['operator.dinas'], $data);
        $cek(200, 'hapus saat diajukan', fn () => $svc->hapus($id2, $u['operator.dinas']));

        $db->transRollback(); // data kembali seperti semula
    }
}