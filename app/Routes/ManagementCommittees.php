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
        $routes->post('listar-reunioes', [ComplianceCommittees::class, 'listMeetings'], ['as' => 'compliance_committees.list_meetings']);
        $routes->post('listar-relatorios', [ComplianceCommittees::class, 'listReports'], ['as' => 'compliance_committees.list_reports']);
        $routes->get('reuniao(:num)', [ComplianceCommittees::class, 'editMeeting'], ['as' => 'compliance_committees.edit_meeting']);
        $routes->get('relatorio(:num)', [ComplianceCommittees::class, 'editReport'], ['as' => 'compliance_committees.edit_report']);
        $routes->post('reuniao/', [ComplianceCommittees::class, 'createMeeting'], ['as' => 'compliance_committees.create_meeting']);
        $routes->post('relatorio/', [ComplianceCommittees::class, 'createReport'], ['as' => 'compliance_committees.create_report']);
        $routes->put('reuniao(:num)', [ComplianceCommittees::class, 'updateMeeting'], ['as' => 'compliance_committees.update_meeting']);
        $routes->put('relatorio(:num)', [ComplianceCommittees::class, 'updateReport'], ['as' => 'compliance_committees.update_report']);
        $routes->delete('reuniao(:num)', [ComplianceCommittees::class, 'deleteMeeting'], ['as' => 'compliance_committees.delete_meeting']);
        $routes->delete('relatorio(:num)', [ComplianceCommittees::class, 'deleteReport'], ['as' => 'compliance_committees.delete_report']);
//        });
    });

    $routes->group('comite-do-sgsi', static function ($routes) {
        $routes->get('/', [SgsiCommittees::class, 'index'], ['as' => 'sgsi_committees']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar-reunioes', [SgsiCommittees::class, 'listMeetings'], ['as' => 'sgsi_committees.list_meetings']);
        $routes->post('listar-relatorios', [SgsiCommittees::class, 'listReports'], ['as' => 'sgsi_committees.list_reports']);
        $routes->get('reuniao(:num)', [SgsiCommittees::class, 'editMeeting'], ['as' => 'sgsi_committees.edit_meeting']);
        $routes->get('relatorio(:num)', [SgsiCommittees::class, 'editReport'], ['as' => 'sgsi_committees.edit_report']);
        $routes->post('reuniao/', [SgsiCommittees::class, 'createMeeting'], ['as' => 'sgsi_committees.create_meeting']);
        $routes->post('relatorio/', [SgsiCommittees::class, 'createReport'], ['as' => 'sgsi_committees.create_report']);
        $routes->put('reuniao(:num)', [SgsiCommittees::class, 'updateMeeting'], ['as' => 'sgsi_committees.update_meeting']);
        $routes->put('relatorio(:num)', [SgsiCommittees::class, 'updateReport'], ['as' => 'sgsi_committees.update_report']);
        $routes->delete('reuniao(:num)', [SgsiCommittees::class, 'deleteMeeting'], ['as' => 'sgsi_committees.delete_meeting']);
        $routes->delete('relatorio(:num)', [SgsiCommittees::class, 'deleteReport'], ['as' => 'sgsi_committees.delete_report']);
//        });
    });

});
