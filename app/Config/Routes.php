<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('payment/create', 'Payment::create');
$routes->post('payment/callback', 'Payment::callback');

