<?php

namespace App\Controllers\Api;

use App\Services\DashboardService;

class DashboardController extends ApiController
{
    public function index()
    {
        return $this->response->setJSON((new DashboardService())->ringkasan($this->user()));
    }
}