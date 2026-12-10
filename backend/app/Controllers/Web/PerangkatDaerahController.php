<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Services\PerangkatDaerahService;
use App\Services\StatusException;

class PerangkatDaerahController extends BaseController
{
    protected $helpers = ['url', 'form', 'tampilan']; 
    protected PerangkatDaerahService $svc;

    public function __construct()
    {
        $this->svc = new PerangkatDaerahService();
    }

    public function index()
    {
        return view('perangkat_daerah/index', [
            'judul' => 'Kelola Perangkat Daerah',
            'rows'  => $this->svc->daftar(),
        ]);
    }

    public function baru()
    {
        return view('perangkat_daerah/form', [
            'judul' => 'Tambah Perangkat Daerah',
            'aksi'  => site_url('perangkat-daerah'),
            'data'  => []
        ]);
    }

    public function simpan()
    {
        $rules = [
            'nama'  => 'required|max_length[150]',
            'kode'  => 'required|max_length[20]|is_unique[perangkat_daerah.kode]',
            'jenis' => 'required|in_list[dinas,badan,kecamatan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->svc->simpan($this->request->getPost(['nama', 'kode', 'jenis']));

        return redirect()->to('perangkat-daerah')->with('sukses', 'Perangkat Daerah berhasil ditambahkan.');
    }

    public function ubah($id)
    {
        try {
            $data = $this->svc->ambil((int)$id);
        } catch (StatusException $e) {
            return redirect()->to('perangkat-daerah')->with('error', $e->getMessage());
        }

        return view('perangkat_daerah/form', [
            'judul' => 'Ubah Perangkat Daerah',
            'aksi'  => site_url("perangkat-daerah/$id/ubah"),
            'data'  => $data
        ]);
    }

    public function perbarui($id)
    {
        $rules = [
            'nama'  => 'required|max_length[150]',
            'kode'  => "required|max_length[20]|is_unique[perangkat_daerah.kode,id,$id]",
            'jenis' => 'required|in_list[dinas,badan,kecamatan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->svc->ubah((int)$id, $this->request->getPost(['nama', 'kode', 'jenis', 'is_active']));
        } catch (StatusException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to('perangkat-daerah')->with('sukses', 'Perangkat Daerah berhasil diperbarui.');
    }

    public function hapus($id)
    {
        try {
            $this->svc->hapus((int)$id);
        } catch (StatusException $e) {
            return redirect()->to('perangkat-daerah')->with('error', $e->getMessage());
        }

        return redirect()->to('perangkat-daerah')->with('sukses', 'Perangkat Daerah berhasil dihapus.');
    }
}