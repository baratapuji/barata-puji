<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', static fn () => redirect()->to('/login'));

$routes->get('login', 'Web\AuthController::form');
$routes->post('login', 'Web\AuthController::login');

$routes->group('', ['filter' => 'webauth'], static function ($routes) {
    $routes->get('dashboard', 'Web\DashboardController::index');
    $routes->post('logout', 'Web\AuthController::logout');
});

$routes->group('permintaan', ['filter' => 'webauth'], static function ($routes) {
    $routes->get('', 'Web\PermintaanController::index');
    $routes->get('(:num)', 'Web\PermintaanController::detail/$1');
});

$routes->group('permintaan', ['filter' => ['webauth', 'role:operator']], static function ($routes) {
    $routes->get('baru', 'Web\PermintaanController::baru');
    $routes->post('', 'Web\PermintaanController::simpan');
    $routes->get('(:num)/ubah', 'Web\PermintaanController::ubah/$1');
    $routes->post('(:num)/ubah', 'Web\PermintaanController::perbarui/$1');
    $routes->post('(:num)/hapus', 'Web\PermintaanController::hapus/$1');
});

$routes->group('permintaan', ['filter' => ['webauth', 'role:admin,developer']], static function ($routes) {
    $routes->post('(:num)/status', 'Web\PermintaanController::ubahStatus/$1');
});

$routes->get('tes-admin', 'Web\DashboardController::index', ['filter' => ['webauth', 'role:admin']]);