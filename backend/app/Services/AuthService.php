<?php

namespace App\Services;

use App\Models\UserModel;

class AuthService
{
    public function cekLogin(string $username, string $password): ?array
    {
        $model = new UserModel();
        $user = $model->where('username', $username)->where('is_active', 1)->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return null;
        }
        $model->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        return $user;
    }
}