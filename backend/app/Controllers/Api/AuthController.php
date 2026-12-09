<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use App\Services\JwtService;

class AuthController extends ApiController
{
    public function login()
    {
        $in = $this->masukan();
        if (empty($in['username']) || empty($in['password'])) {
            return $this->galatValidasi(['username' => 'Username dan password wajib diisi.']);
        }

        $user = (new AuthService())->cekLogin((string) $in['username'], (string) $in['password']);
        if (! $user) {
            return $this->response->setStatusCode(401)->setJSON(['pesan' => 'Username atau password salah.']);
        }

        return $this->response->setJSON([
            'token'      => (new JwtService())->buat($user, JwtService::TTL_API),
            'berlaku_s'  => JwtService::TTL_API,
            'user'       => $this->publik($user),
        ]);
    }

    public function saya()
    {
        return $this->response->setJSON(['user' => $this->publik($this->user())]);
    }

    // jangan pernah mengirim password_hash
    private function publik(array $u): array
    {
        return ['id' => (int) $u['id'], 'nama' => $u['nama'], 'username' => $u['username'], 'peran' => $u['peran'], 'perangkat_daerah_id' => $u['perangkat_daerah_id'] ?? null];
    }
}