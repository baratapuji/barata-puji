<?php

namespace App\Controllers\Api;

use App\Models\PermintaanModel;
use App\Services\CatatanProgresService;
use App\Services\LampiranService;
use App\Services\PermintaanService;
use App\Services\StatusException;
use App\Services\StatusService;

class PermintaanController extends ApiController
{
    public function index()
    {
        $rows = (new PermintaanModel())->forUser($this->user())->orderBy('id', 'DESC')->findAll();

        return $this->response->setJSON(['data' => $rows]);
    }

    public function tampil(int $id)
    {
        try {
            return $this->response->setJSON((new PermintaanService())->detailLengkap($id, $this->user()));
        } catch (StatusException $e) {
            return $this->galat($e);
        }
    }

    public function opsi()
    {
        return $this->response->setJSON(['jenis' => \App\Domain\Jenis::DAFTAR]);
    }

    public function simpan()
    {
        $in = $this->masukan();
        if (! $this->validateData($in, PermintaanService::aturan(), PermintaanService::pesan())) {
            return $this->galatValidasi($this->validator->getErrors());
        }

        try {
            $id = (new PermintaanService())->buat($this->user(), array_intersect_key($in, array_flip(['judul', 'jenis', 'deskripsi', 'target_tanggal'])));
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return $this->response->setStatusCode(201)->setJSON(['id' => $id]);
    }

    public function perbarui(int $id)
    {
        $in = $this->masukan();
        if (! $this->validateData($in, PermintaanService::aturan(), PermintaanService::pesan())) {
            return $this->galatValidasi($this->validator->getErrors());
        }

        try {
            (new PermintaanService())->ubah($id, $this->user(), array_intersect_key($in, array_flip(['judul', 'jenis', 'deskripsi', 'target_tanggal'])));
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return $this->response->setJSON(['pesan' => 'Permintaan berhasil diubah.']);
    }

    public function hapus(int $id)
    {
        try {
            (new PermintaanService())->hapus($id, $this->user());
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return $this->response->setJSON(['pesan' => 'Permintaan berhasil dihapus.']);
    }

    public function ubahStatus(int $id)
    {
        $in = $this->masukan();

        try {
            (new StatusService())->ubahStatus(
                $id,
                (string) ($in['ke'] ?? ''),
                $this->user(),
                array_intersect_key($in, array_flip(['catatan', 'prioritas', 'developer_id']))
            );
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return $this->response->setJSON(['pesan' => 'Status berhasil diubah.']);
    }

    public function catatan(int $id)
    {
        try {
            (new CatatanProgresService())->tambah($id, $this->user(), (string) ($this->masukan()['isi'] ?? ''));
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return $this->response->setStatusCode(201)->setJSON(['pesan' => 'Catatan progres ditambahkan.']);
    }

    public function lampiranTambah(int $id)
    {
        $berkas = $this->request->getFile('berkas');
        if (! LampiranService::adaFile($berkas)) {
            return $this->galatValidasi(['berkas' => 'Pilih file terlebih dahulu.']);
        }

        try {
            (new LampiranService())->simpan($id, $this->user(), $berkas);
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return $this->response->setStatusCode(201)->setJSON(['pesan' => 'Lampiran berhasil diunggah.']);
    }

    public function lampiranUnduh(int $id)
    {
        try {
            $file = (new LampiranService())->untukUnduh($id, $this->user());
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return $this->response->download($file['path'], null, true)
            ->setFileName($file['nama_file'])
            ->setHeader('X-Content-Type-Options', 'nosniff');
    }

    public function lampiranHapus(int $id)
    {
        try {
            (new LampiranService())->hapus($id, $this->user());
        } catch (StatusException $e) {
            return $this->galat($e);
        }

        return $this->response->setJSON(['pesan' => 'Lampiran berhasil dihapus.']);
    }
}