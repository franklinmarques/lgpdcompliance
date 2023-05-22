<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->get('login', 'Login::index', ['as' => 'login']);
$routes->post('login', 'Login::signUp', ['as' => 'signup']);
$routes->post('login/restore', 'Login::restore', ['as' => 'login.restore']);
$routes->get('forgot-password', 'ForgotPassword::index');
$routes->post('forgot-password', 'ForgotPassword::store');
$routes->post('home/restore-session', 'Home::restoreSession', ['as' => 'restore_session']);
$routes->get('home/logout', 'Home::logout', ['as' => 'logout']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->addRedirect('home', '/');
    $routes->post('profile', 'Profile::save');
    $routes->get('profile', 'Profile::index');
});

require APPPATH . 'Routes/Administrator.php';
require APPPATH . 'Routes/Candidate.php';
require APPPATH . 'Routes/Client.php';
require APPPATH . 'Routes/Committee.php';
require APPPATH . 'Routes/ComplianceManagement.php';
require APPPATH . 'Routes/Company.php';
require APPPATH . 'Routes/Organization.php';
require APPPATH . 'Routes/ScopeManagement.php';
require APPPATH . 'Routes/Employee.php';
require APPPATH . 'Routes/Recruitment.php';
