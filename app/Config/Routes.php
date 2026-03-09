<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==================================================
// Public
// ==================================================
$routes->get('/', 'Home::index');
$routes->get('packageBooking/(:segment)', 'Home::packageBooking/$1');
$routes->get('detail/(:segment)', 'Home::detail/$1');
$routes->get('terms', 'Home::terms');


// ==================================================
// Vendor Auth
// ==================================================
$routes->group('vendor', function ($routes) {

    // Auth
    $routes->get('login', 'VendorAuth::login');
    $routes->post('authenticate', 'VendorAuth::authenticate');
    $routes->get('logout', 'VendorAuth::logout');
    $routes->post('store', 'VendorAuth::store');

    // Dashboard
    $routes->get('dashboard', 'VendorController::dashboard');
    $routes->get('vendors', 'VendorController::vendors');
    $routes->get('packages', 'VendorController::packages');
    $routes->get('report', 'ReportController::packageReport');
    $routes->get('calendar', 'VendorController::calendars');
    $routes->get('calendarData', 'VendorController::calendarData');
    $routes->get('statistic', 'VendorController::statistics');
    $routes->get('profile', 'aVendorController::profile');

    // Products
    $routes->get('add_product', 'VendorController::add_product');
    $routes->post('save_product', 'VendorController::save_product');

    $routes->get('manage_products', 'VendorController::manage_products');
    $routes->get('delete_product/(:num)', 'VendorController::delete_product/$1');
    $routes->get('edit_product/(:num)', 'VendorController::edit_product/$1');
    $routes->post('edit_product/(:num)', 'VendorController::update_product/$1');
});


// ==================================================
// Admin Auth & Dashboard
// ==================================================
$routes->group('admin', function ($routes) {

    // Auth
    $routes->get('login', 'AdminAuth::login');
    $routes->post('authenticate', 'AdminAuth::authenticate');
    $routes->get('logout', 'AdminAuth::logout');

    // Dashboard
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('vendors', 'AdminController::vendors');
    $routes->get('packages', 'AdminController::packages');
    $routes->get('report', 'ReportController::packageReport');
    $routes->get('calendar', 'AdminController::calendars');
    $routes->get('calendarData', 'AdminController::calendarData');

    // Package Approval
    $routes->get('manage_package', 'AdminController::get_product');
    $routes->get('approved_package/(:num)', 'AdminController::approve_package/$1');
    $routes->get('reject_package/(:num)', 'AdminController::reject_package/$1');

    // Vendor Registration
    $routes->get('vendor_register', 'AdminController::vendor_register_view');
    $routes->post('vendor_save', 'AdminController::vendor_register');
    $routes->get('vendor_card', 'AdminController::vendor_card');
    $routes->get('vendor_manage', 'AdminController::vendor_manage');

    // Cards
    $routes->get('card', 'CardController::index');
    $routes->post('card/settings', 'CardController::saveSettings');
    $routes->post('card/card/save', 'CardController::saveCard');
    $routes->get('card/card/delete/(:num)', 'CardController::deleteCard/$1');

    // Social Media
    $routes->get('media', 'SocialMediaController::media_edit');
    $routes->post('social-media/save', 'SocialMediaController::save_media');

    // Carousel
    $routes->get('carousel', 'CarouselController::index');
    $routes->post('carousel/upload', 'CarouselController::upload');
    $routes->post('carousel/delete/(:num)', 'CarouselController::delete/$1');
    $routes->post('carousel/reorder', 'CarouselController::reorder');

    // Navbar
    $routes->get('navbar', 'NavBarController::index');
    $routes->post('navbar/saveHeader', 'NavBarController::saveHeader');
    $routes->post('navbar/saveVideo', 'NavBarController::saveVideo');

    $routes->post('navbar/nav/create', 'NavBarController::createNav');
    $routes->post('navbar/nav/update/(:num)', 'NavBarController::updateNav/$1');
    $routes->post('navbar/nav/delete/(:num)', 'NavBarController::deleteNav/$1');
    $routes->post('navbar/nav/reorder', 'NavBarController::reorderNav');

    // Description
    $routes->get('description', 'DescriptionController::index');
    $routes->post('description/save', 'DescriptionController::save');
});


// ==================================================
// Booking
// ==================================================
$routes->group('booking', function ($routes) {
    $routes->post('save', 'BookingControllerV1::save');
    $routes->post('callback', 'BookingControllerV1::callback');
    $routes->get('thankyou/(:num)', 'BookingControllerV1::thankyou/$1');
});


// ==================================================
// Public Calendar
// ==================================================
$routes->group('public-calendar', function ($routes) {
    $routes->get('/', 'PublicCalendarController::index');
    $routes->get('bookings', 'PublicCalendarController::bookings');
    $routes->get('summary', 'PublicCalendarController::summary');
});

$routes->group('public-calendar-view', function ($routes) {
    $routes->get('/', 'CalendarView::index');
    $routes->get('bookings', 'CalendarView::bookings');
    $routes->get('summary', 'CalendarView::summary');
});


// ==================================================
// Physical Booking
// ==================================================
$routes->get('physical-booking', 'PhysicalBooking::index');
$routes->get('generate-physical-token', 'PhysicalBooking::generateToken');
$routes->get('packageBooking/physical/(:segment)', 'PhysicalBooking::index/$1');


