<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Services\AuthService;

class AuthController extends BaseController
{
    protected $helpers = ['url'];

    public function form()
    {
        return view('auth/login');
    }

    public function login()
    {
        if (! $this->validate(['username' => 'required', 'password' => 'required'])) {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $user = (new AuthService())->cekLogin(
            (string) $this->request->getPost('username'),
            (string) $this->request->getPost('password')
        );
        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate(); // cegah session fixation
        session()->set('user_id', $user['id']);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}