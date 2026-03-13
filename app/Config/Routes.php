<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::process');
$routes->get('/logout', 'Auth::logout');

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::admin');
    $routes->resource('books', ['controller' => 'Admin\BooksController']);
    $routes->resource('users', ['controller' => 'Admin\UsersController']);
    $routes->resource('borrowings', ['controller' => 'Admin\BorrowingsController']);
});

$routes->group('user', ['filter' => 'auth:user'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::user');
    $routes->get('books', 'User\BooksController::index');
    $routes->get('borrowings', 'User\BorrowingsController::index');
    $routes->post('borrowings/store', 'User\BorrowingsController::store');
});
