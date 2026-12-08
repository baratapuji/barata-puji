<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    protected $helpers = ['url'];

    public function index()
    {
        return view('dashboard/index');
    }
}