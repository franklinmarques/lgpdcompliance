<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Compliance\Incidents;
use App\Controllers\Compliance\ProcessualStructure;
use App\Controllers\Compliance\RightHolders;
use App\Controllers\Compliance\Risks;
use App\Controllers\Compliance\Threats;
use App\Controllers\Compliance\Vulnerabilities;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('estrutura-processual', static function ($routes) {
        $routes->get('/', [ProcessualStructure::class, 'index'], ['as' => 'processual_structure']);
        $routes->get('data-mapping/(:num)', [ProcessualStructure::class, 'dataMapping'], ['as' => 'processual_structure.data_mapping']);
        $routes->post('data-mapping', [ProcessualStructure::class, 'saveDataMapping'], ['as' => 'processual_structure.data_mapping_save']);
        $routes->delete('data-mapping/delete/(:num)', [ProcessualStructure::class, 'deleteDataMapping'], ['as' => 'processual_structure.data_mapping_delete']);
        $routes->group('api', static function ($routes) {
            $routes->get('atualizar-filtro', [ProcessualStructure::class, 'updateFilters'], ['as' => 'processual_structure.update_filters']);
            $routes->get('editar-estruturas', [ProcessualStructure::class, 'editStructures'], ['as' => 'processual_structure.edit_structures']);
            $routes->post('listar', [ProcessualStructure::class, 'list'], ['as' => 'processual_structure.list']);
            $routes->get('processo', [ProcessualStructure::class, 'new'], ['as' => 'processual_structure.new']);
            $routes->get('processo/(:num)', [ProcessualStructure::class, 'edit'], ['as' => 'processual_structure.edit']);
            $routes->post('processo', [ProcessualStructure::class, 'create'], ['as' => 'processual_structure.create']);
            $routes->put('processo/(:num)', [ProcessualStructure::class, 'update'], ['as' => 'processual_structure.update']);
            $routes->delete('processo/(:num)', [ProcessualStructure::class, 'delete'], ['as' => 'processual_structure.delete']);
        });
    });

    $routes->group('gestao-de-direitos-dos-titulares', static function ($routes) {
        $routes->get('/', [RightHolders::class, 'index'], ['as' => 'right_holders']);
//        $routes->group('api', static function ($routes) {
        $routes->get('atualizar-filtro', [RightHolders::class, 'updateFilters'], ['as' => 'right_holders.update_filters']);
        $routes->post('listar-descricoes', [RightHolders::class, 'listDescriptions'], ['as' => 'right_holders.list_descriptions']);
        $routes->post('listar-tratamentos', [RightHolders::class, 'listHandlings'], ['as' => 'right_holders.list_handlings']);
        $routes->get('(:num)', [RightHolders::class, 'edit'], ['as' => 'right_holders.edit']);
        $routes->post('/', [RightHolders::class, 'create'], ['as' => 'right_holders.create']);
        $routes->put('(:num)', [RightHolders::class, 'update'], ['as' => 'right_holders.update']);
        $routes->delete('(:num)', [RightHolders::class, 'delete'], ['as' => 'right_holders.delete']);
//        });
    });

    $routes->group('gestao-de-vulnerabilidades', static function ($routes) {
        $routes->get('/', [Vulnerabilities::class, 'index'], ['as' => 'vulnerabilities']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar-mapa', [Vulnerabilities::class, 'listMap'], ['as' => 'vulnerabilities.list_map']);
        $routes->post('listar-gestao', [Vulnerabilities::class, 'listManagement'], ['as' => 'vulnerabilities.list_management']);
        $routes->post('listar-tratamento', [Vulnerabilities::class, 'listTreatment'], ['as' => 'vulnerabilities.list_treatment']);
        $routes->get('map/(:num)', [Vulnerabilities::class, 'editMap'], ['as' => 'vulnerabilities.edit_map']);
        $routes->get('gestao/(:num)', [Vulnerabilities::class, 'editManagement'], ['as' => 'vulnerabilities.edit_management']);
        $routes->get('tratamento/(:num)', [Vulnerabilities::class, 'editTreatment'], ['as' => 'vulnerabilities.edit_treatment']);
        $routes->post('map', [Vulnerabilities::class, 'createMap'], ['as' => 'vulnerabilities.create_map']);
        $routes->post('gestao', [Vulnerabilities::class, 'createManagement'], ['as' => 'vulnerabilities.create_management']);
        $routes->post('tratamento', [Vulnerabilities::class, 'createTreatment'], ['as' => 'vulnerabilities.create_treatment']);
        $routes->put('map/(:num)', [Vulnerabilities::class, 'updateMap'], ['as' => 'vulnerabilities.update_map']);
        $routes->put('gestao/(:num)', [Vulnerabilities::class, 'updateManagement'], ['as' => 'vulnerabilities.update_management']);
        $routes->put('tratamento/(:num)', [Vulnerabilities::class, 'updateTreatment'], ['as' => 'vulnerabilities.update_treatment']);
        $routes->delete('map/(:num)', [Vulnerabilities::class, 'deleteMap'], ['as' => 'vulnerabilities.delete_map']);
        $routes->delete('gestao/(:num)', [Vulnerabilities::class, 'deleteManagement'], ['as' => 'vulnerabilities.delete_management']);
        $routes->delete('tratamento/(:num)', [Vulnerabilities::class, 'deleteTreatment'], ['as' => 'vulnerabilities.delete_treatment']);
//        });
    });

    $routes->group('gestao-de-ameacas', static function ($routes) {
        $routes->get('/', [Threats::class, 'index'], ['as' => 'threats']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar-mapa', [Threats::class, 'listMap'], ['as' => 'threats.list_map']);
        $routes->post('listar-gestao', [Threats::class, 'listManagement'], ['as' => 'threats.list_management']);
        $routes->post('listar-tratamento', [Threats::class, 'listTreatment'], ['as' => 'threats.list_treatment']);
        $routes->get('map/(:num)', [Threats::class, 'editMap'], ['as' => 'threats.edit_map']);
        $routes->get('gestao/(:num)', [Threats::class, 'editManagement'], ['as' => 'threats.edit_management']);
        $routes->get('tratamento/(:num)', [Threats::class, 'editTreatment'], ['as' => 'threats.edit_treatment']);
        $routes->post('map', [Threats::class, 'createMap'], ['as' => 'threats.create_map']);
        $routes->post('gestao', [Threats::class, 'createManagement'], ['as' => 'threats.create_management']);
        $routes->post('tratamento', [Threats::class, 'createTreatment'], ['as' => 'threats.create_treatment']);
        $routes->put('map/(:num)', [Threats::class, 'updateMap'], ['as' => 'threats.update_map']);
        $routes->put('gestao/(:num)', [Threats::class, 'updateManagement'], ['as' => 'threats.update_management']);
        $routes->put('tratamento/(:num)', [Threats::class, 'updateTreatment'], ['as' => 'threats.update_treatment']);
        $routes->delete('map/(:num)', [Threats::class, 'deleteMap'], ['as' => 'threats.delete_map']);
        $routes->delete('gestao/(:num)', [Threats::class, 'deleteManagement'], ['as' => 'threats.delete_management']);
        $routes->delete('tratamento/(:num)', [Threats::class, 'deleteTreatment'], ['as' => 'threats.delete_treatment']);
//        });
    });

    $routes->group('gestao-de-incidentes', static function ($routes) {
        $routes->get('/', [Incidents::class, 'index'], ['as' => 'incidents']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [Incidents::class, 'list'], ['as' => 'incidents.list']);
        $routes->get('(:num)', [Incidents::class, 'edit'], ['as' => 'incidents.edit']);
        $routes->get('detalhes/(:num)', [Incidents::class, 'editDetails'], ['as' => 'incidents.edit_details']);
        $routes->post('/', [Incidents::class, 'create'], ['as' => 'incidents.create']);
        $routes->put('(:num)', [Incidents::class, 'update'], ['as' => 'incidents.update']);
        $routes->post('detalhes', [Incidents::class, 'saveDetails'], ['as' => 'incidents.save_details']);
        $routes->delete('(:num)', [Incidents::class, 'delete'], ['as' => 'incidents.delete']);
        $routes->delete('detalhes/(:num)', [Incidents::class, 'deleteDetails'], ['as' => 'incidents.delete_details']);
//        });
    });

    $routes->group('gestao-de-riscos', static function ($routes) {
        $routes->get('/', [Risks::class, 'index'], ['as' => 'risks']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [Risks::class, 'list'], ['as' => 'risks.list']);
        $routes->get('(:num)', [Risks::class, 'edit'], ['as' => 'risks.edit']);
        $routes->get('detalhes/(:num)', [Risks::class, 'editDetails'], ['as' => 'risks.edit_details']);
        $routes->post('/', [Risks::class, 'create'], ['as' => 'risks.create']);
        $routes->put('(:num)', [Risks::class, 'update'], ['as' => 'risks.update']);
        $routes->post('detalhes', [Risks::class, 'saveDetails'], ['as' => 'risks.save_details']);
        $routes->delete('(:num)', [Risks::class, 'delete'], ['as' => 'risks.delete']);
        $routes->delete('detalhes/(:num)', [Risks::class, 'deleteDetails'], ['as' => 'risks.delete_details']);
//        });
    });

});
