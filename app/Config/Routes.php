<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('contact', 'Home::contact');
$routes->get('experience', 'Home::experience');
$routes->get('projects', 'Home::projects');
$routes->get('test', 'Home::test');
$routes->post('home/sendEmail', 'Home::sendEmail');
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('experience', 'admin_side\admin_experience\controller_experience::index');
    $routes->post('experience/save', 'admin_side\admin_experience\controller_experience::save');
    $routes->post('experience/update/(:num)', 'admin_side\admin_experience\controller_experience::update/$1');
    $routes->post('experience/end/(:num)', 'admin_side\admin_experience\controller_experience::end/$1');
    $routes->post('experience/delete/(:num)', 'admin_side\admin_experience\controller_experience::delete/$1');
});
$routes->get('login', 'Auth::index');
$routes->post('auth/login_process', 'Auth::login_process');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);
