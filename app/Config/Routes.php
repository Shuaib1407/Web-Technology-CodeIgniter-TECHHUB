
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Homepage
$routes->get('/', 'NewsController::index');

// Authentication
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');

$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');

$routes->get('logout', 'AuthController::logout');

// Dashboard
$routes->get('dashboard', 'Dashboard::index');

// News
$routes->get('news', 'NewsController::index');
$routes->get('news/(:num)', 'NewsController::show/$1');

$routes->get('publish', 'NewsController::publish');
$routes->post('publish', 'NewsController::store');

$routes->get('news/edit/(:num)', 'NewsController::edit/$1');
$routes->post('news/update/(:num)', 'NewsController::update/$1');
$routes->post('news/delete/(:num)', 'NewsController::delete/$1');
$routes->get('manage-articles', 'NewsController::manage');
$routes->get('profile', 'AuthController::profile');
$routes->post('profile', 'AuthController::updateProfile');
$routes->get('logout', 'AuthController::logout');
$routes->get('/', 'NewsController::index');