<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Login::login');   // show login form
$routes->post('login', 'Login::attemptLogin');
$routes->get('/register', 'Register::index');
$routes->post('/register/store', 'Register::store');
$routes->get('/logout', 'Login::logout');


// Vendor registration & login routes
$routes->get('vendor/register', 'VendorAuth::register');
$routes->post('vendor/store', 'VendorAuth::store');

$routes->get('vendor/login', 'VendorAuth::login');
$routes->post('vendor/authenticate', 'VendorAuth::authenticate');
$routes->get('vendor/logout', 'VendorAuth::logout');

// Vendor dashboard form
$routes->get('vendor-package/create', 'VendorController::create'); // show the form
$routes->post('vendor/stores', 'VendorController::store');          // handle form submission
$routes->get('/vendor/dashboard', 'VendorController::dashboard');
// Vendor Packages
$routes->get('/vendor/packages', 'VendorController::packages');
$routes->post('/vendor/packages/store', 'VendorController::store');

// Vendor Bookings
$routes->get('/vendor/bookings', 'VendorController::bookings');

// Vendor Earnings
$routes->get('/vendor/earnings', 'VendorController::earnings');


// Admin login
$routes->get('admin/login', 'AdminAuth::login');
$routes->post('admin/authenticate', 'AdminAuth::authenticate');
$routes->get('admin/logout', 'AdminAuth::logout');

// Admin dashboard
$routes->get('/admin/dashboard', 'AdminController::dashboard');
$routes->get('/admin/approveVendor/(:num)', 'AdminController::approveVendor/$1');
$routes->get('/admin/rejectVendor/(:num)', 'AdminController::rejectVendor/$1');
$routes->get('/admin/approvePackage/(:num)', 'AdminController::approvePackage/$1');
$routes->get('/admin/rejectPackage/(:num)', 'AdminController::rejectPackage/$1');
$routes->get('/admin/vendors', 'AdminController::vendors');
$routes->get('/admin/packages', 'AdminController::packages');
$routes->get('/admin/report', 'ReportController::packageReport');



$routes->get('/discovery', 'Discovery::index');
$routes->get('/packages/(:num)', 'Discovery::details/$1');

$routes->group('booking', ['namespace' => 'App\Controllers'], function($routes) {
    // Handle booking form submission
    $routes->post('store/(:num)', 'BookingController::store/$1');

    // (Optional) If you want direct access to confirmation page by booking_id
    $routes->get('confirmation/(:num)', 'BookingController::confirmation/$1');
});




