<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['cliente']], static function ($routes) {
    $routes->get('ead/treinamento-cliente', 'Home::index');
});
