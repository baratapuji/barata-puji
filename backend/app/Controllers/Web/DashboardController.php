<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Services\DashboardService;
use App\Services\JwtService;

class DashboardController extends BaseController
{
    protected $helpers = ['url', 'tampilan'];

    public function index()
    {
        $data = (new DashboardService())->ringkasan(JwtService::user());
        $data['judul'] = 'Dashboard';

        return view('dashboard/index', $data);
    }
}