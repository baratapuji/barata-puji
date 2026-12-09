<?php

namespace App\Filters;

use App\Models\UserModel;
use App\Services\JwtService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        $token = preg_match('/^Bearer\s+(\S+)$/i', $header, $m) ? $m[1] : null;
        $payload = $token ? (new JwtService())->verifikasi($token) : null;
        $user = $payload ? (new UserModel())->where('is_active', 1)->find((int) $payload['sub']) : null;

        if (! $user) {
            return service('response')->setStatusCode(401)->setJSON(['pesan' => 'Token tidak valid atau kedaluwarsa.']);
        }

        JwtService::setUser($user);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}