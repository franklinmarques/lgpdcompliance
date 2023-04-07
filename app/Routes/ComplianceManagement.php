<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Compliance\ProcessualStructure;
use App\Controllers\Compliance\RightHolders;
use App\Controllers\Compliance\Vulnerabilities;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('estrutura-processual', static function ($routes) {
        $routes->get('/', [ProcessualStructure::class, 'index'], ['as' => 'processual_structure']);
        $routes->get('data-mapping', [ProcessualStructure::class, 'dataMapping'], ['as' => 'processual_structure.data_mapping']);
        $routes->get('data-mapping/edit', [ProcessualStructure::class, 'editDataMapping'], ['as' => 'processual_structure.data_mapping_edit']);
        $routes->post('data-mapping/save', [ProcessualStructure::class, 'saveDataMapping'], ['as' => 'processual_structure.data_mapping_save']);
        $routes->delete('data-mapping/delete', [ProcessualStructure::class, 'deleteDataMapping'], ['as' => 'processual_structure.data_mapping_delete']);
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
        $routes->get('map/(:num)', [Vulnerabilities::class, 'editMap'], ['as' => 'vulnerabilities.edit_map']);
        $routes->post('map', [Vulnerabilities::class, 'createMap'], ['as' => 'vulnerabilities.create_map']);
        $routes->put('map/(:num)', [Vulnerabilities::class, 'updateMap'], ['as' => 'vulnerabilities.update_map']);
        $routes->delete('map/(:num)', [Vulnerabilities::class, 'deleteMap'], ['as' => 'vulnerabilities.delete_map']);
//        });
    });

});
