<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('contact', 'Home::contact');
$routes->get('experience', 'Home::experience');
$routes->get('projects', 'Projects::index');
$routes->get('projects/github', 'Projects::github');
$routes->get('projects/thumbnail/(:segment)', 'Projects::thumbnail/$1');
$routes->get('test', 'Home::test');
$routes->post('home/sendEmail', 'Home::sendEmail');
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('experience', 'admin_side\admin_experience\controller_experience::index');
    $routes->post('experience/save', 'admin_side\admin_experience\controller_experience::save');
    $routes->post('experience/update/(:num)', 'admin_side\admin_experience\controller_experience::update/$1');
    $routes->post('experience/end/(:num)', 'admin_side\admin_experience\controller_experience::end/$1');
    $routes->post('experience/delete/(:num)', 'admin_side\admin_experience\controller_experience::delete/$1');
    $routes->get('projects', 'admin_side\AdminProjects::index');
    $routes->get('projects/new', 'admin_side\AdminProjects::create');
    $routes->get('projects/(:segment)/edit', 'admin_side\AdminProjects::edit/$1');
    $routes->get('projects/thumbnail/(:segment)', 'admin_side\AdminProjects::thumbnail/$1');
    $routes->post('projects/save', 'admin_side\AdminProjects::save');
    $routes->post('projects/sync', 'admin_side\AdminProjects::sync');
    $routes->post('projects/(:segment)/update', 'admin_side\AdminProjects::update/$1');
    $routes->post('projects/(:segment)/publish', 'admin_side\AdminProjects::publish/$1');
    $routes->post('projects/(:segment)/delete', 'admin_side\AdminProjects::delete/$1');
    $routes->post('projects/(:segment)/children/add', 'admin_side\AdminProjects::addChild/$1');
    $routes->post('projects/(:segment)/children/(:segment)/update', 'admin_side\AdminProjects::updateChild/$1/$2');
    $routes->post('projects/(:segment)/children/(:segment)/delete', 'admin_side\AdminProjects::deleteChild/$1/$2');
});
$routes->get('login', 'Auth::index');
$routes->post('auth/login_process', 'Auth::login_process');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);
