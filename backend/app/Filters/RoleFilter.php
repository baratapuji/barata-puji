<?php

namespace App\Filters;

use App\Services\JwtService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (in_array(JwtService::user()['peran'] ?? null, $arguments ?? [], true)) {
            return;
        }

        $pesan = 'Anda tidak berhak mengakses sumber daya ini.';
        $respons = service('response')->setStatusCode(403);

        return str_starts_with(ltrim($request->getUri()->getPath(), '/'), 'api/')
            ? $respons->setJSON(['pesan' => $pesan])
            : $respons->setBody('403 - ' . $pesan);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
