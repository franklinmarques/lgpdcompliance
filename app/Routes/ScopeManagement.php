<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\ScopeManagement\JobStructure;
use App\Controllers\ScopeManagement\NormativeStructure;
use App\Controllers\ScopeManagement\ResponsibilityMatrixes;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('estrutura-normativa', static function ($routes) {
        $routes->get('/', [NormativeStructure::class, 'index'], ['as' => 'normative_structure']);
        $routes->post('listar-normas', [NormativeStructure::class, 'listStandards'], ['as' => 'normative_structure.list_standards']);
        $routes->post('listar-requisitos', [NormativeStructure::class, 'listRequirements'], ['as' => 'normative_structure.list_requirements']);
        $routes->get('norma/editar/(:num)', [NormativeStructure::class, 'editStandard'], ['as' => 'normative_structure.edit_standard']);
        $routes->get('requisito/novo', [NormativeStructure::class, 'newRequirement'], ['as' => 'normative_structure.new_requirement']);
        $routes->get('requisito/editar/(:num)', [NormativeStructure::class, 'editRequirement'], ['as' => 'normative_structure.edit_requirement']);
        $routes->post('norma/add', [NormativeStructure::class, 'createStandard'], ['as' => 'normative_structure.create_standard']);
        $routes->post('requisito/add', [NormativeStructure::class, 'createRequirement'], ['as' => 'normative_structure.create_requirement']);
        $routes->put('norma/update/(:num)', [NormativeStructure::class, 'updateStandard'], ['as' => 'normative_structure.update_standard']);
        $routes->put('requisito/update/(:num)', [NormativeStructure::class, 'updateRequirement'], ['as' => 'normative_structure.update_requirement']);
        $routes->delete('norma/delete/(:num)', [NormativeStructure::class, 'deleteStandard'], ['as' => 'normative_structure.delete_standard']);
        $routes->delete('requisito/delete/(:num)', [NormativeStructure::class, 'deleteRequirement'], ['as' => 'normative_structure.delete_requirement']);
    });

    $routes->group('matriz-de-responsabilidades', static function ($routes) {
        $routes->get('/', [ResponsibilityMatrixes::class, 'index'], ['as' => 'responsibility_matrixes']);
        $routes->post('listar', [ResponsibilityMatrixes::class, 'list'], ['as' => 'responsibility_matrixes.list']);
        $routes->get('novo', [ResponsibilityMatrixes::class, 'new'], ['as' => 'responsibility_matrixes.new']);
        $routes->get('editar/(:num)', [ResponsibilityMatrixes::class, 'edit'], ['as' => 'responsibility_matrixes.edit']);
        $routes->get('estruturas', [ResponsibilityMatrixes::class, 'getStructures'], ['as' => 'responsibility_matrixes.get_structures']);
        $routes->get('atribuicoes/(:num)', [ResponsibilityMatrixes::class, 'setAssignments'], ['as' => 'responsibility_matrixes.set_assignments']);
        $routes->post('add', [ResponsibilityMatrixes::class, 'create'], ['as' => 'responsibility_matrixes.create']);
        $routes->put('update/(:num)', [ResponsibilityMatrixes::class, 'update'], ['as' => 'responsibility_matrixes.update']);
        $routes->post('atribuicoes/(:num)', [ResponsibilityMatrixes::class, 'saveAssignments'], ['as' => 'responsibility_matrixes.save_assignments']);
        $routes->delete('delete/(:num)', [ResponsibilityMatrixes::class, 'delete'], ['as' => 'responsibility_matrixes.delete']);
    });

});
