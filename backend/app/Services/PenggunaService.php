<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\PerangkatDaerahModel;

class PenggunaService
{
    protected UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function daftar(): array
    {
        return $this->model->orderBy('id', 'ASC')->findAll();
    }

    public function daftarPd(): array
    {
        return (new PerangkatDaerahModel())->orderBy('nama', 'ASC')->findAll();
    }

    public function ambil(int $id): array
    {
        $data = $this->model->find($id);
        if (! $data) {
            throw new StatusException('Pengguna tidak ditemukan.', 404);
        }
        return $data;
    }

    public function simpan(array $input): int
    {
        $data = [
            'nama'                => $input['nama'],
            'username'            => $input['username'],
            'email'               => $input['email'] ?: null,
            'peran'               => $input['peran'],
            'perangkat_daerah_id' => $input['perangkat_daerah_id'],
            'password_hash'       => password_hash($input['password'], PASSWORD_DEFAULT),
            'is_active'           => 1,
        ];

        return $this->model->insert($data, true);
    }

    public function ubah(int $id, array $input, array $currentUser): void
    {
        $this->ambil($id); // pastikan ada

        // Cegah admin menonaktifkan/mengubah peran dirinya sendiri (opsional, safety)
        if ($id === $currentUser['id'] && $input['peran'] !== 'admin') {
            throw new StatusException('Anda tidak dapat mengubah peran Anda sendiri.', 403);
        }

        $data = [
            'nama'                => $input['nama'],
            'username'            => $input['username'],
            'email'               => $input['email'] ?: null,
            'peran'               => $input['peran'],
            'perangkat_daerah_id' => $input['perangkat_daerah_id'],
            'is_active'           => isset($input['is_active']) ? 1 : 0,
        ];

        if (! empty($input['password'])) {
            $data['password_hash'] = password_hash($input['password'], PASSWORD_DEFAULT);
        }

        $this->model->update($id, $data);
    }

    public function hapus(int $id, array $currentUser): void
    {
        if ($id === $currentUser['id']) {
            throw new StatusException('Anda tidak dapat menghapus akun Anda sendiri.', 403);
        }

        try {
            $this->model->delete($id);
        } catch (\Exception $e) {
            // Tangkap error Foreign Key dari database
            throw new StatusException('Gagal menghapus. Pengguna ini memiliki riwayat permintaan terkait.', 409);
        }
    }
}