<?php

namespace App\Services;

use App\Models\PerangkatDaerahModel;

class PerangkatDaerahService
{
    protected PerangkatDaerahModel $model;

    public function __construct()
    {
        $this->model = new PerangkatDaerahModel();
    }

    public function daftar(): array
    {
        return $this->model->orderBy('id', 'ASC')->findAll();
    }

    public function ambil(int $id): array
    {
        $data = $this->model->find($id);
        if (! $data) {
            throw new StatusException('Perangkat Daerah tidak ditemukan.', 404);
        }
        return $data;
    }

    public function simpan(array $input): int
    {
        $data = [
            'nama'      => $input['nama'],
            'kode'      => strtoupper($input['kode']),
            'jenis'     => $input['jenis'],
            'is_active' => 1,
        ];

        return $this->model->insert($data, true);
    }

    public function ubah(int $id, array $input): void
    {
        $this->ambil($id);

        $data = [
            'nama'      => $input['nama'],
            'kode'      => strtoupper($input['kode']),
            'jenis'     => $input['jenis'],
            'is_active' => isset($input['is_active']) ? 1 : 0,
        ];

        $this->model->update($id, $data);
    }

    public function hapus(int $id): void
    {
        try {
            $this->model->delete($id);
        } catch (\Exception $e) {
            throw new StatusException('Gagal menghapus. Perangkat Daerah ini sedang digunakan oleh Pengguna atau Permintaan.', 409);
        }
    }
}