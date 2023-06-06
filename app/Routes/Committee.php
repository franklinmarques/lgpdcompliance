<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Committees\Meetings;
use App\Controllers\Committees\Members;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('comites', static function ($routes) {
        $routes->get('/', [Members::class, 'index'], ['as' => 'committees']);
        $routes->post('listar', [Members::class, 'list'], ['as' => 'committees.list']);
        $routes->get('membros/novo', [Members::class, 'newMember'], ['as' => 'committees.new_member']);
        $routes->get('(:num)', [Members::class, 'edit'], ['as' => 'committees.edit']);
        $routes->get('membros/(:num)', [Members::class, 'editMember'], ['as' => 'committees.edit_member']);
        $routes->get('estruturas', [Members::class, 'getStructures'], ['as' => 'committees.get_structures']);
        $routes->post('/', [Members::class, 'create'], ['as' => 'committees.create']);
        $routes->post('membros', [Members::class, 'createMember'], ['as' => 'committees.create_member']);
        $routes->put('(:num)', [Members::class, 'update'], ['as' => 'committees.update']);
        $routes->put('membros/(:num)', [Members::class, 'updateMember'], ['as' => 'committees.update_member']);
        $routes->delete('(:num)', [Members::class, 'delete'], ['as' => 'committees.delete']);
        $routes->delete('membros/(:num)', [Members::class, 'deleteMember'], ['as' => 'committees.delete_member']);
    });

    $routes->group('reunioes-de-comite', static function ($routes) {
        $routes->get('/', [Meetings::class, 'index'], ['as' => 'committee_meetings']);
        $routes->post('listar', [Meetings::class, 'list'], ['as' => 'committee_meetings.list']);
        $routes->get('nova', [Meetings::class, 'new'], ['as' => 'committee_meetings.new']);
        $routes->get('(:num)', [Meetings::class, 'edit'], ['as' => 'committee_meetings.edit']);
        $routes->get('pauta/(:num)', [Meetings::class, 'editMinute'], ['as' => 'committee_meetings.edit_minute']);
        $routes->get('pauta/visualizar/(:num)', [Meetings::class, 'viewMinute'], ['as' => 'committee_meetings.view_minute']);
        $routes->get('pauta/imprimir/(:num)', [Meetings::class, 'printMinute'], ['as' => 'committee_meetings.print_minute']);
        $routes->post('/', [Meetings::class, 'create'], ['as' => 'committee_meetings.create']);
        $routes->put('(:num)', [Meetings::class, 'update'], ['as' => 'committee_meetings.update']);
        $routes->put('pauta/(:num)', [Meetings::class, 'saveMinute'], ['as' => 'committee_meetings.save_minute']);
        $routes->delete('(:num)', [Meetings::class, 'delete'], ['as' => 'committee_meetings.delete']);
        $routes->delete('pauta/(:num)', [Meetings::class, 'deleteMinute'], ['as' => 'committee_meetings.delete_minute']);
    });

});
