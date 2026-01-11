<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Vendor registration & login routes
$routes->post('vendor/store', 'VendorAuth::store');

$routes->get('vendor/login', 'VendorAuth::login');
$routes->post('vendor/authenticate', 'VendorAuth::authenticate');
$routes->get('vendor/logout', 'VendorAuth::logout');

// Vendor dashboard form
$routes->get('/vendor/dashboard', 'VendorController::dashboard');
$routes->get('/vendor/vendors', 'VendorController::vendors');
$routes->get('/vendor/packages', 'VendorController::packages');
$routes->get('/vendor/report', 'ReportController::packageReport');
$routes->get('/vendor/calendar', 'VendorController::calendars');
$routes->get('/vendor/calendarData', 'VendorController::calendarData');
$routes->get('/vendor/statistic', 'VendorController::statistics');
$routes->get('/vendor/add_product', 'VendorController::add_product');
$routes->post('/vendor/save_product', 'VendorController::save_product');
$routes->get('/vendor/manage_products', 'VendorController::manage_products');



// Admin login
$routes->get('admin/login', 'AdminAuth::login');
$routes->post('admin/authenticate', 'AdminAuth::authenticate');
$routes->get('admin/logout', 'AdminAuth::logout');

// Admin dashboard
$routes->get('/admin/dashboard', 'AdminController::dashboard');
$routes->get('/admin/vendors', 'AdminController::vendors');
$routes->get('/admin/packages', 'AdminController::packages');
$routes->get('/admin/report', 'ReportController::packageReport');
$routes->get('/admin/calendar', 'AdminController::calendars');
$routes->get('/admin/calendarData', 'AdminController::calendarData');
$routes->get('/admin/statistic', 'AdminController::statistics');

$routes->get('public-calendar', 'PublicCalendarController::index');
$routes->get('public-calendar/bookings', 'PublicCalendarController::bookings');
$routes->get('public-calendar/summary', 'PublicCalendarController::summary');



$routes->get('packageBooking', 'Home::packageBooking');
$routes->group('booking', function($routes) {
    $routes->post('save', 'BookingControllerV1::save');       // Save + create Bill
    $routes->post('callback', 'BookingControllerV1::callback'); // Billplz callback
    $routes->get('thankyou/(:num)', 'BookingControllerV1::thankyou/$1'); // Thank you page
});

$routes->get('test-email', 'Testmail::index');


$routes->get('physical-booking', 'PhysicalBooking::index');
$routes->get('generate-physical-token', 'PhysicalBooking::generateToken');


// Show the drag & drop editor form
$routes->get('/builder/editor', 'Builder::editor');

// Save the page layout (POST)
$routes->post('/builder/save', 'Builder::save');

// View a saved page by id
$routes->get('/builder/view', 'Builder::view');




