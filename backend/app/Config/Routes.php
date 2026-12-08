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