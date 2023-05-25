<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Committees\Meetings;
use App\Controllers\Committees\Members;
use App\Controllers\Committees\Types;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('comite/tipos', static function ($routes) {
        $routes->get('/', [Types::class, 'index'], ['as' => 'committee_types']);
        $routes->post('listar', [Types::class, 'list'], ['as' => 'committee_types.list']);
        $routes->get('(:num)', [Types::class, 'edit'], ['as' => 'committee_types.edit']);
        $routes->post('/', [Types::class, 'create'], ['as' => 'committee_types.create']);
        $routes->put('(:num)', [Types::class, 'update'], ['as' => 'committee_types.update']);
        $routes->delete('(:num)', [Types::class, 'delete'], ['as' => 'committee_types.delete']);
    });

    $routes->group('comite/reunioes', static function ($routes) {
        $routes->get('/', [Meetings::class, 'index'], ['as' => 'committee_meetings']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [Meetings::class, 'list'], ['as' => 'committee_meetings.list']);
        $routes->get('(:num)', [Meetings::class, 'edit'], ['as' => 'committee_meetings.edit']);
        $routes->get('pauta/(:num)', [Meetings::class, 'editMinute'], ['as' => 'committee_meetings.edit_minute']);
        $routes->get('pauta/visualizar/(:num)', [Meetings::class, 'viewMinute'], ['as' => 'committee_meetings.view_minute']);
        $routes->get('pauta/imprimir/(:num)', [Meetings::class, 'printMinute'], ['as' => 'committee_meetings.print_minute']);
        $routes->post('/', [Meetings::class, 'create'], ['as' => 'committee_meetings.create']);
        $routes->put('(:num)', [Meetings::class, 'update'], ['as' => 'committee_meetings.update']);
        $routes->put('pauta/(:num)', [Meetings::class, 'saveMinute'], ['as' => 'committee_meetings.save_minute']);
        $routes->delete('(:num)', [Meetings::class, 'delete'], ['as' => 'committee_meetings.delete']);
        $routes->delete('pauta/(:num)', [Meetings::class, 'deleteMinute'], ['as' => 'committee_meetings.delete_minute']);
//        });
    });

    $routes->group('comite/membros', static function ($routes) {
        $routes->get('/', [Members::class, 'index'], ['as' => 'committee_members']);
        $routes->post('listar', [Members::class, 'list'], ['as' => 'committee_members.list']);
        $routes->get('(:num)', [Members::class, 'edit'], ['as' => 'committee_members.edit']);
        $routes->get('usuario', [Members::class, 'getUser'], ['as' => 'committee_members.get_user']);
        $routes->post('/', [Members::class, 'create'], ['as' => 'committee_members.create']);
        $routes->put('(:num)', [Members::class, 'update'], ['as' => 'committee_members.update']);
        $routes->delete('(:num)', [Members::class, 'delete'], ['as' => 'committee_members.delete']);
    });

});
