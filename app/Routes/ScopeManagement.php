<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\ScopeManagement\JobStructure;
use App\Controllers\ScopeManagement\NormativeLegalStructure;
use App\Controllers\ScopeManagement\ResponsibilityMatrixes;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('estrutura-normativa-legal', static function ($routes) {
        $routes->get('/', [NormativeLegalStructure::class, 'index'], ['as' => 'normative_legal_structure']);
        $routes->post('listar', [NormativeLegalStructure::class, 'list'], ['as' => 'normative_legal_structure.list']);
        $routes->get('novo', [NormativeLegalStructure::class, 'new'], ['as' => 'normative_legal_structure.new']);
        $routes->get('(:num)', [NormativeLegalStructure::class, 'edit'], ['as' => 'normative_legal_structure.edit']);
        $routes->get('requisito/novo/(:num)', [NormativeLegalStructure::class, 'newRequirement'], ['as' => 'normative_legal_structure.new_requirement']);
        $routes->get('requisito/(:num)', [NormativeLegalStructure::class, 'editRequirement'], ['as' => 'normative_legal_structure.edit_requirement']);
        $routes->post('/', [NormativeLegalStructure::class, 'create'], ['as' => 'normative_legal_structure.create']);
        $routes->post('requisito/(:num)', [NormativeLegalStructure::class, 'createRequirement'], ['as' => 'normative_legal_structure.create_requirement']);
        $routes->put('(:num)', [NormativeLegalStructure::class, 'update'], ['as' => 'normative_legal_structure.update']);
        $routes->put('requisito/(:num)', [NormativeLegalStructure::class, 'updateRequirement'], ['as' => 'normative_legal_structure.update_requirement']);
        $routes->delete('(:num)', [NormativeLegalStructure::class, 'delete'], ['as' => 'normative_legal_structure.delete']);
        $routes->delete('requisito/(:num)', [NormativeLegalStructure::class, 'deleteRequirement'], ['as' => 'normative_legal_structure.delete_requirement']);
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
