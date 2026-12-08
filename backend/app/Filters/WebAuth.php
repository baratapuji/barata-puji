<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class WebAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $id = session('user_id');
        $user = $id ? (new UserModel())->where('is_active', 1)->find($id) : null;

        if (! $user) {
            return redirect()->to('/login');
        }
        // selalu ambil peran terbaru dari database
        session()->set(['nama' => $user['nama'], 'peran' => $user['peran']]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
