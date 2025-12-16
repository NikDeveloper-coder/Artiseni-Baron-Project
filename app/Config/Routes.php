<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('payment/create', 'Payment::create');
$routes->post('payment/callback', 'Payment::callback');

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

$routes->get('/vendor/calendar', 'VendorController::calendars');
$routes->get('/vendor/calendarData', 'VendorController::calendarData');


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




