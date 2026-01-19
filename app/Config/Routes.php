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
$routes->get('/vendor/delete_product/(:num)', 'VendorController::delete_product/$1');
$routes->get('/vendor/edit_product/(:num)', 'VendorController::edit_product/$1');
$routes->post('/vendor/edit_product/(:num)', 'VendorController::update_product/$1');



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
$routes->get('/admin/manage_package', 'AdminController::get_product');
$routes->get('/admin/approved_package/(:num)', 'AdminController::approve_package/$1');
$routes->get('/admin/reject_package/(:num)', 'AdminController::reject_package/$1');
$routes->get('admin/card', 'CardController::index');
$routes->post('admin/card/settings', 'CardController::saveSettings');
$routes->post('admin/card/card/save', 'CardController::saveCard');
$routes->get('admin/card/card/delete/(:num)', 'CardController::deleteCard/$1');
$routes->get('admin/header', 'HeaderController::index');

//Calendar Public View
$routes->get('public-calendar', 'PublicCalendarController::index');
$routes->get('public-calendar/bookings', 'PublicCalendarController::bookings');
$routes->get('public-calendar/summary', 'PublicCalendarController::summary');

$routes->get('public-calendar-view', 'CalendarView::index');
$routes->get('public-calendar-view/bookings', 'CalendarView::bookings');
$routes->get('public-calendar-view/summary', 'CalendarView::summary');



$routes->get('packageBooking', 'Home::packageBooking');
$routes->group('booking', function($routes) {
    $routes->post('save', 'BookingControllerV1::save');       // Save + create Bill
    $routes->post('callback', 'BookingControllerV1::callback'); // Billplz callback
    $routes->get('thankyou/(:num)', 'BookingControllerV1::thankyou/$1'); // Thank you page
});

$routes->get('test-email', 'Testmail::index');


$routes->get('physical-booking', 'PhysicalBooking::index');
$routes->get('generate-physical-token', 'PhysicalBooking::generateToken');


$routes->get('/admin/media', 'SocialMediaController::media_edit');
$routes->post('/admin/social-media/save', 'SocialMediaController::save_media');
$routes->get('/admin/card', 'CardController::index');




