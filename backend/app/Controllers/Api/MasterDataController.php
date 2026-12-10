<?php

namespace App\Controllers\Api;

use App\Models\UserModel;
use App\Models\PerangkatDaerahModel;

class MasterDataController extends ApiController
{
    public function pengguna()
    {
        $user = $this->user();
        if ($user['peran'] !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON(['pesan' => 'Akses ditolak.']);
        }

        $rows = (new UserModel())->select('id, nama, username, email, peran, is_active')->orderBy('nama', 'ASC')->findAll();
        return $this->response->setJSON(['data' => $rows]);
    }

    public function perangkatDaerah()
    {
        $user = $this->user();
        if ($user['peran'] !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON(['pesan' => 'Akses ditolak.']);
        }

        $rows = (new PerangkatDaerahModel())->select('id, nama, kode, jenis, is_active')->orderBy('nama', 'ASC')->findAll();
        return $this->response->setJSON(['data' => $rows]);
    }
}