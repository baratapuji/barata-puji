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


// ==========================================
// ADMIN MASTER DATA
// ==========================================
$routes->group('', ['filter' => ['webauth', 'role:admin']], static function ($routes) {
    
    // Master Pengguna
    $routes->get('pengguna', 'Web\PenggunaController::index');
    $routes->get('pengguna/baru', 'Web\PenggunaController::baru');
    $routes->post('pengguna', 'Web\PenggunaController::simpan');
    $routes->get('pengguna/(:num)/ubah', 'Web\PenggunaController::ubah/$1');
    $routes->post('pengguna/(:num)/ubah', 'Web\PenggunaController::perbarui/$1');
    $routes->post('pengguna/(:num)/hapus', 'Web\PenggunaController::hapus/$1');

    // Master Perangkat Daerah
    $routes->get('perangkat-daerah', 'Web\PerangkatDaerahController::index');
    $routes->get('perangkat-daerah/baru', 'Web\PerangkatDaerahController::baru');
    $routes->post('perangkat-daerah', 'Web\PerangkatDaerahController::simpan');
    $routes->get('perangkat-daerah/(:num)/ubah', 'Web\PerangkatDaerahController::ubah/$1');
    $routes->post('perangkat-daerah/(:num)/ubah', 'Web\PerangkatDaerahController::perbarui/$1');
    $routes->post('perangkat-daerah/(:num)/hapus', 'Web\PerangkatDaerahController::hapus/$1');
});

// semua peran (data dibatasi di PermintaanModel::forUser)
$routes->group('permintaan', ['filter' => 'webauth'], static function ($routes) {
    $routes->get('', 'Web\PermintaanController::index');
    $routes->get('(:num)', 'Web\PermintaanController::detail/$1');
    $routes->get('lampiran/(:num)', 'Web\PermintaanController::lampiranUnduh/$1');
});

// operator
$routes->group('permintaan', ['filter' => ['webauth', 'role:operator']], static function ($routes) {
    $routes->get('baru', 'Web\PermintaanController::baru');
    $routes->post('', 'Web\PermintaanController::simpan');
    $routes->get('(:num)/ubah', 'Web\PermintaanController::ubah/$1');
    $routes->post('(:num)/ubah', 'Web\PermintaanController::perbarui/$1');
    $routes->post('(:num)/hapus', 'Web\PermintaanController::hapus/$1');
    $routes->post('(:num)/lampiran', 'Web\PermintaanController::lampiranTambah/$1');
    $routes->post('lampiran/(:num)/hapus', 'Web\PermintaanController::lampiranHapus/$1');
});

// admin dan developer (aturan lengkap ada di StatusService)
$routes->group('permintaan', ['filter' => ['webauth', 'role:admin,developer']], static function ($routes) {
    $routes->post('(:num)/status', 'Web\PermintaanController::ubahStatus/$1');
});

// developer
$routes->group('permintaan', ['filter' => ['webauth', 'role:developer']], static function ($routes) {
    $routes->post('(:num)/catatan', 'Web\PermintaanController::catatanTambah/$1');
});

// API (JWT Bearer). CSRF sudah dikecualikan untuk api/* di Filters.php
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->post('login', 'AuthController::login');

    $routes->group('', ['filter' => 'apiauth'], static function ($routes) {
        $routes->get('saya', 'AuthController::saya');
        $routes->get('dashboard', 'DashboardController::index');
        $routes->get('opsi', 'PermintaanController::opsi');

        // semua peran (data dibatasi di PermintaanModel::forUser dan service)
        $routes->get('permintaan', 'PermintaanController::index');
        $routes->get('permintaan/(:num)', 'PermintaanController::tampil/$1');
        $routes->get('lampiran/(:num)', 'PermintaanController::lampiranUnduh/$1');

        // operator
        $routes->group('', ['filter' => 'role:operator'], static function ($routes) {
            $routes->post('permintaan', 'PermintaanController::simpan');
            $routes->put('permintaan/(:num)', 'PermintaanController::perbarui/$1');
            $routes->delete('permintaan/(:num)', 'PermintaanController::hapus/$1');
            $routes->post('permintaan/(:num)/lampiran', 'PermintaanController::lampiranTambah/$1');
            $routes->delete('lampiran/(:num)', 'PermintaanController::lampiranHapus/$1');
        });

        // Khusus Admin
        $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
            $routes->get('pengguna', 'MasterDataController::pengguna');
            $routes->get('perangkat-daerah', 'MasterDataController::perangkatDaerah');
        });

        // admin dan developer
        $routes->post('permintaan/(:num)/status', 'PermintaanController::ubahStatus/$1', ['filter' => 'role:admin,developer']);

        // developer
        $routes->post('permintaan/(:num)/catatan', 'PermintaanController::catatan/$1', ['filter' => 'role:developer']);
    });
});

$routes->get('tes-admin', 'Web\DashboardController::index', ['filter' => ['webauth', 'role:admin']]);