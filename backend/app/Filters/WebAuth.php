<?php

namespace App\Filters;

use App\Models\UserModel;
use App\Services\JwtService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class WebAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $token = $request->getCookie(JwtService::COOKIE);
        $payload = $token ? (new JwtService())->verifikasi($token) : null;
        $user = $payload ? (new UserModel())->where('is_active', 1)->find((int) $payload['sub']) : null;

        if (! $user) {
            return redirect()->to('/login')->deleteCookie(JwtService::COOKIE);
        }

        JwtService::setUser($user); // peran terbaru dari database, bukan dari token
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}