<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\ManagementCommittees\ComplianceCommittees;
use App\Controllers\ManagementCommittees\SgsiCommittees;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('comite-de-compliance', static function ($routes) {
        $routes->get('/', [ComplianceCommittees::class, 'index'], ['as' => 'compliance_committees']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [ComplianceCommittees::class, 'list'], ['as' => 'compliance_committees.list']);
        $routes->get('reuniao/(:num)', [ComplianceCommittees::class, 'editMeeting'], ['as' => 'compliance_committees.edit_meeting']);
        $routes->get('pauta/(:num)', [ComplianceCommittees::class, 'editSchedule'], ['as' => 'compliance_committees.edit_schedule']);
        $routes->get('pauta/visualizar/(:num)', [ComplianceCommittees::class, 'viewSchedule'], ['as' => 'compliance_committees.view_schedule']);
        $routes->get('pauta/imprimir/(:num)', [ComplianceCommittees::class, 'printSchedule'], ['as' => 'compliance_committees.print_schedule']);
        $routes->post('reuniao', [ComplianceCommittees::class, 'createMeeting'], ['as' => 'compliance_committees.create_meeting']);
        $routes->put('reuniao/(:num)', [ComplianceCommittees::class, 'updateMeeting'], ['as' => 'compliance_committees.update_meeting']);
        $routes->put('pauta/(:num)', [ComplianceCommittees::class, 'saveSchedule'], ['as' => 'compliance_committees.save_schedule']);
        $routes->delete('reuniao/(:num)', [ComplianceCommittees::class, 'deleteMeeting'], ['as' => 'compliance_committees.delete_meeting']);
        $routes->delete('pauta/(:num)', [ComplianceCommittees::class, 'deleteSchedule'], ['as' => 'compliance_committees.delete_schedule']);
//        });
    });

    $routes->group('comite-de-sgsi', static function ($routes) {
        $routes->get('/', [SgsiCommittees::class, 'index'], ['as' => 'sgsi_committees']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [SgsiCommittees::class, 'list'], ['as' => 'sgsi_committees.list']);
        $routes->get('reuniao/(:num)', [SgsiCommittees::class, 'editMeeting'], ['as' => 'sgsi_committees.edit_meeting']);
        $routes->get('pauta/(:num)', [SgsiCommittees::class, 'editSchedule'], ['as' => 'sgsi_committees.edit_schedule']);
        $routes->get('pauta/visualizar/(:num)', [SgsiCommittees::class, 'viewSchedule'], ['as' => 'sgsi_committees.view_schedule']);
        $routes->get('pauta/imprimir/(:num)', [SgsiCommittees::class, 'printSchedule'], ['as' => 'sgsi_committees.print_schedule']);
        $routes->post('reuniao', [SgsiCommittees::class, 'createMeeting'], ['as' => 'sgsi_committees.create_meeting']);
        $routes->put('reuniao/(:num)', [SgsiCommittees::class, 'updateMeeting'], ['as' => 'sgsi_committees.update_meeting']);
        $routes->put('pauta/(:num)', [SgsiCommittees::class, 'saveSchedule'], ['as' => 'sgsi_committees.save_schedule']);
        $routes->delete('reuniao/(:num)', [SgsiCommittees::class, 'deleteMeeting'], ['as' => 'sgsi_committees.delete_meeting']);
        $routes->delete('pauta/(:num)', [SgsiCommittees::class, 'deleteSchedule'], ['as' => 'sgsi_committees.delete_schedule']);
    });

});
