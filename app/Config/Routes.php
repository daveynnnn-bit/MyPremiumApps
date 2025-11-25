<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Pages::index');

$routes->get('contact', 'Pages::contact');
$routes->get('bayar', 'Pages::bayar');
$routes->get('shop', 'Pages::shop');
$routes->get('product-details', 'Pages::productDetails');
$routes->post('contact/submit', 'Contact::submit');
$routes->get('bayar', 'Bayar::index');
$routes->post('bayar/submit', 'Bayar::submit');
$routes->get('admin/payments', 'Admin::payments');



