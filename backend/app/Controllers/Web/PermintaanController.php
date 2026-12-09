<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Domain\Jenis;
use App\Models\CatatanProgresModel;
use App\Models\PerangkatDaerahModel;
use App\Models\PermintaanModel;
use App\Models\RiwayatStatusModel;
use App\Models\UserModel;
use App\Services\PermintaanService;
use App\Services\StatusException;
use App\Services\StatusService;

class PermintaanController extends BaseController
{
    protected $helpers = ['url', 'form', 'tampilan'];

    private ?array $userCache = null;

    public function index()
    {
        $rows = (new PermintaanModel())->forUser($this->user())->orderBy('id', 'DESC')->findAll();

        return view('permintaan/index', [
            'judul' => 'Daftar Permintaan',
            'rows'  => $rows,
            'pd'    => array_column((new PerangkatDaerahModel())->findAll(), 'nama', 'id'),
        ]);
    }

    public function baru()
    {
        return view('permintaan/form', ['judul' => 'Ajukan Permintaan', 'aksi' => site_url('permintaan'), 'data' => []]);
    }

    public function simpan()
    {
        if (! $this->validate(PermintaanService::aturan(), PermintaanService::pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $id = (new PermintaanService())->buat($this->user(), $this->request->getPost(['judul', 'jenis', 'deskripsi', 'target_tanggal']));
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return redirect()->to("permintaan/$id")->with('sukses', 'Permintaan berhasil diajukan.');
    }

    public function detail(int $id)
    {
        try {
            $p = (new PermintaanService())->ambil($id, $this->user());
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        $pengguna = array_column((new UserModel())->select('id, nama')->findAll(), 'nama', 'id');

        return view('permintaan/detail', [
            'judul'      => $p['nomor'],
            'p'          => $p,
            'pd'         => (new PerangkatDaerahModel())->find($p['perangkat_daerah_id'])['nama'] ?? '-',
            'pemohon'    => $pengguna[$p['pemohon_id']] ?? '-',
            'developer'  => $pengguna[$p['developer_id']] ?? '-',
            'riwayat'    => (new RiwayatStatusModel())->untukPermintaan($id),
            'progres'    => (new CatatanProgresModel())->untukPermintaan($id),
            'developers' => (new UserModel())->select('id, nama')->where('peran', 'developer')->where('is_active', 1)->findAll(),
        ]);
    }

    public function ubah(int $id)
    {
        try {
            $svc = new PermintaanService();
            $svc->cekMilikOperator($id, $this->user());
            $data = $svc->ambil($id, $this->user());
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return view('permintaan/form', ['judul' => 'Ubah Permintaan', 'aksi' => site_url("permintaan/$id/ubah"), 'data' => $data]);
    }

    public function perbarui(int $id)
    {
        if (! $this->validate(PermintaanService::aturan(), PermintaanService::pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            (new PermintaanService())->ubah($id, $this->user(), $this->request->getPost(['judul', 'jenis', 'deskripsi', 'target_tanggal']));
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return redirect()->to("permintaan/$id")->with('sukses', 'Permintaan berhasil diubah.');
    }

    public function hapus(int $id)
    {
        try {
            (new PermintaanService())->hapus($id, $this->user());
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return redirect()->to('permintaan')->with('sukses', 'Permintaan berhasil dihapus.');
    }

    public function ubahStatus(int $id)
    {
        try {
            (new StatusService())->ubahStatus(
                $id,
                (string) $this->request->getPost('ke'),
                $this->user(),
                $this->request->getPost(['catatan', 'prioritas', 'developer_id'])
            );
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return redirect()->to("permintaan/$id")->with('sukses', 'Status berhasil diubah.');
    }

    private function user(): array
    {
        return $this->userCache ??= (new UserModel())->find((int) session('user_id'));
    }

    // 403/404 tampil sebagai halaman galat; 422/500 kembali ke halaman sebelumnya dengan pesan
    private function galat(StatusException $e)
    {
        if (in_array($e->getCode(), [403, 404], true)) {
            return service('response')->setStatusCode($e->getCode())
                ->setBody(view('permintaan/galat', ['judul' => 'Galat', 'kode' => $e->getCode(), 'pesan' => $e->getMessage()]));
        }

        return redirect()->back()->withInput()->with('error', $e->getMessage())->with('errors', $e->errors);
    }
}