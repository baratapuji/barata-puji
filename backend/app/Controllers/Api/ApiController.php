<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\JwtService;
use App\Services\StatusException;

abstract class ApiController extends BaseController
{
    protected function user(): array
    {
        return JwtService::user();
    }

    // Body JSON kalau ada, kalau tidak form biasa (multipart)
    protected function masukan(): array
    {
        return $this->request->is('json') ? (array) $this->request->getJSON(true) : (array) $this->request->getPost();
    }

    protected function galat(StatusException $e)
    {
        return $this->response->setStatusCode($e->getCode())->setJSON(['pesan' => $e->getMessage(), 'galat' => $e->errors ?? []]);
    }

    protected function galatValidasi(array $galat)
    {
        return $this->response->setStatusCode(422)->setJSON(['pesan' => 'Data tidak valid.', 'galat' => $galat]);
    }
}