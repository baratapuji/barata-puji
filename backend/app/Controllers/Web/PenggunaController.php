<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Services\JwtService;
use App\Services\PenggunaService;
use App\Services\StatusException;

class PenggunaController extends BaseController
{
    protected $helpers = ['url', 'form', 'tampilan']; 
    protected PenggunaService $svc;

    public function __construct()
    {
        $this->svc = new PenggunaService();
    }

    public function index()
    {
        return view('pengguna/index', [
            'judul' => 'Kelola Pengguna',
            'rows'  => $this->svc->daftar(),
            'pd'    => array_column((new \App\Models\PerangkatDaerahModel())->findAll(), 'nama', 'id'),
        ]);
    }

    public function baru()
    {
        return view('pengguna/form', [
            'judul'     => 'Tambah Pengguna',
            'aksi'      => site_url('pengguna'),
            'data'      => [],
            'daftar_pd' => $this->svc->daftarPd()
        ]);
    }

    public function simpan()
    {
        $rules = [
            'nama'                => 'required|max_length[100]',
            'username'            => 'required|max_length[50]|is_unique[users.username]',
            'email'               => 'permit_empty|valid_email|max_length[150]|is_unique[users.email]',
            'peran'               => 'required|in_list[admin,developer,operator]',
            'perangkat_daerah_id' => 'required|integer',
            'password'            => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->svc->simpan($this->request->getPost(['nama', 'username', 'email', 'peran', 'perangkat_daerah_id', 'password']));

        return redirect()->to('pengguna')->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function ubah($id)
    {
        try {
            $data = $this->svc->ambil((int)$id);
        } catch (StatusException $e) {
            return redirect()->to('pengguna')->with('error', $e->getMessage());
        }

        return view('pengguna/form', [
            'judul'     => 'Ubah Pengguna',
            'aksi'      => site_url("pengguna/$id/ubah"),
            'data'      => $data,
            'daftar_pd' => $this->svc->daftarPd()
        ]);
    }

    public function perbarui($id)
    {
        $rules = [
            'nama'                => 'required|max_length[100]',
            'username'            => "required|max_length[50]|is_unique[users.username,id,$id]",
            'email'               => "permit_empty|valid_email|max_length[150]|is_unique[users.email,id,$id]",
            'peran'               => 'required|in_list[admin,developer,operator]',
            'perangkat_daerah_id' => 'required|integer',
            'password'            => 'permit_empty|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->svc->ubah((int)$id, $this->request->getPost(['nama', 'username', 'email', 'peran', 'perangkat_daerah_id', 'password', 'is_active']), JwtService::user());
        } catch (StatusException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to('pengguna')->with('sukses', 'Pengguna berhasil diperbarui.');
    }

    public function hapus($id)
    {
        try {
            $this->svc->hapus((int)$id, JwtService::user());
        } catch (StatusException $e) {
            return redirect()->to('pengguna')->with('error', $e->getMessage());
        }

        return redirect()->to('pengguna')->with('sukses', 'Pengguna berhasil dihapus.');
    }
}