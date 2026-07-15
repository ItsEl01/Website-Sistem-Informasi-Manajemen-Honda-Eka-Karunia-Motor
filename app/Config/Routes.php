<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attempt');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('/logout', 'AuthController::logout');
    $routes->get('/dashboard', 'DashboardController::index');
    $routes->get('/backups/excel', 'BackupController::excel');
    $routes->get('/orders', 'OrderController::index');
    $routes->get('/orders/history', 'OrderController::history');
    $routes->get('/orders/create', 'OrderController::create');
    $routes->post('/orders/store', 'OrderController::store');
    $routes->get('/orders/(:num)', 'OrderController::show/$1');
    $routes->get('/orders/(:num)/edit', 'OrderController::edit/$1');
    $routes->post('/orders/(:num)/update', 'OrderController::update/$1');
    $routes->post('/orders/(:num)/delete', 'OrderController::delete/$1');
    $routes->post('/orders/(:num)/arrived', 'OrderController::arrived/$1');
    $routes->post('/orders/(:num)/taken', 'OrderController::taken/$1');
    $routes->post('/orders/(:num)/payments/store', 'PaymentController::store/$1');
    $routes->get('/orders/(:num)/payments', 'OrderController::show/$1');
    $routes->get('/orders/(:num)/receipt', 'ReceiptController::show/$1');
    $routes->get('/orders/(:num)/whatsapp', 'WhatsAppController::send/$1');
});
