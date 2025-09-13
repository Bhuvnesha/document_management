<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Document Management System Routes
$routes->get('documents', 'Documents::index');
$routes->get('documents/new', 'Documents::new');
$routes->post('documents/upload', 'Documents::upload');
$routes->get('documents/download/(:num)', 'Documents::download/$1');
$routes->get('documents/delete/(:num)', 'Documents::delete/$1');
$routes->get('documents/view/(:num)', 'Documents::view/$1');
