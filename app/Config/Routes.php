<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Portfolio::index');
$routes->get('members', 'Portfolio::members');
$routes->get('member/(:num)', 'Portfolio::detail/$1');
$routes->get('about', 'Portfolio::about');
$routes->get('contact', 'Portfolio::contact');

$routes->get('index', 'Admin::index');
