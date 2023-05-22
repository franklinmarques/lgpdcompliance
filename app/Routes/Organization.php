<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\ScopeManagement\BusinessGroup;
use App\Controllers\Organization\Departments;
use App\Controllers\Organization\Functions;
use App\Controllers\Organization\Users;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('estrutura-departamental', static function ($routes) {
        $routes->get('/', [Departments::class, 'index'], ['as' => 'organization_departments']);
        // $routes->group('api', static function ($routes) {
        $routes->post('listar', [Departments::class, 'list'], ['as' => 'organization_departments.list']);
        $routes->get('novo-departamento/(:num)', [Departments::class, 'newDepartment'], ['as' => 'organization_departments.new_department']);
        $routes->get('nova-area/(:num)', [Departments::class, 'newArea'], ['as' => 'organization_departments.new_area']);
        $routes->get('novo-setor/(:num)', [Departments::class, 'newSector'], ['as' => 'organization_departments.new_sector']);
        $routes->get('unidade/(:num)', [Departments::class, 'editUnit'], ['as' => 'organization_departments.edit_unit']);
        $routes->get('departamento/(:num)', [Departments::class, 'editDepartment'], ['as' => 'organization_departments.edit_department']);
        $routes->get('area/(:num)', [Departments::class, 'editArea'], ['as' => 'organization_departments.edit_area']);
        $routes->get('setor/(:num)', [Departments::class, 'editSector'], ['as' => 'organization_departments.edit_sector']);
        $routes->post('unidade', [Departments::class, 'createUnit'], ['as' => 'organization_departments.create_unit']);
        $routes->post('departamento', [Departments::class, 'createDepartment'], ['as' => 'organization_departments.create_department']);
        $routes->post('area', [Departments::class, 'createArea'], ['as' => 'organization_departments.create_area']);
        $routes->post('setor', [Departments::class, 'createSector'], ['as' => 'organization_departments.create_sector']);
        $routes->put('unidade/(:num)', [Departments::class, 'updateUnit'], ['as' => 'organization_departments.update_unit']);
        $routes->put('departamento/(:num)', [Departments::class, 'updateDepartment'], ['as' => 'organization_departments.update_department']);
        $routes->put('area/(:num)', [Departments::class, 'updateArea'], ['as' => 'organization_departments.update_area']);
        $routes->put('setor/(:num)', [Departments::class, 'updateSector'], ['as' => 'organization_departments.update_sector']);
        $routes->delete('unidade/(:num)', [Departments::class, 'deleteUnit'], ['as' => 'organization_departments.delete_unit']);
        $routes->delete('departamento/(:num)', [Departments::class, 'deleteDepartment'], ['as' => 'organization_departments.delete_department']);
        $routes->delete('area/(:num)', [Departments::class, 'deleteArea'], ['as' => 'organization_departments.delete_area']);
        $routes->delete('setor/(:num)', [Departments::class, 'deleteSector'], ['as' => 'organization_departments.delete_sector']);
        // });
    });

    $routes->group('estrutura-funcional', static function ($routes) {
        $routes->get('/', [Functions::class, 'index'], ['as' => 'organization_functions']);
        // $routes->group('api', static function ($routes) {
        $routes->get('atualizar-filtro', [Functions::class, 'updateFilters'], ['as' => 'organization_functions.update_filters']);
        $routes->post('listar', [Functions::class, 'list'], ['as' => 'organization_functions.list']);
        $routes->post('listar-funcoes', [Functions::class, 'listFunctions'], ['as' => 'organization_functions.list_functions']);
        $routes->get('nova-funcao/(:num)', [Functions::class, 'newFunction'], ['as' => 'organization_functions.new_function']);
        $routes->get('cargo/(:num)', [Functions::class, 'editOffice'], ['as' => 'organization_functions.edit_office']);
        $routes->post('cargo', [Functions::class, 'createOffice'], ['as' => 'organization_functions.create_office']);
        $routes->put('cargo/(:num)', [Functions::class, 'updateOffice'], ['as' => 'organization_functions.update_office']);
        $routes->delete('cargo/(:num)', [Functions::class, 'deleteOffice'], ['as' => 'organization_functions.delete_office']);
        $routes->get('funcao/(:num)', [Functions::class, 'editFunction'], ['as' => 'organization_functions.edit_function']);
        $routes->post('funcao', [Functions::class, 'createFunction'], ['as' => 'organization_functions.create_function']);
        $routes->put('funcao/(:num)', [Functions::class, 'updateFunction'], ['as' => 'organization_functions.update_function']);
        $routes->delete('funcao/(:num)', [Functions::class, 'deleteFunction'], ['as' => 'organization_functions.delete_function']);
        // });
    });

    $routes->group('usuarios', static function ($routes) {
        $routes->get('/', [Users::class, 'index'], ['as' => 'users']);
        $routes->get('novo', [Users::class, 'new'], ['as' => 'users.new']);
        $routes->get('endereco-completo', [Users::class, 'getFullAddress'], ['as' => 'users.full_address']);
        $routes->get('cidades', [Users::class, 'getCities'], ['as' => 'users.cities']);
        $routes->get('filtrar-estruturas', [Users::class, 'filterStructures'], ['as' => 'users.filter_structures']);
        $routes->get('filtrar-cargo-funcao', [Users::class, 'filterFunctions'], ['as' => 'users.filter_functions']);
        $routes->get('editar/(:num)', [Users::class, 'edit'], ['as' => 'users.edit']);
        $routes->post('/', [Users::class, 'create'], ['as' => 'users.create']);
        $routes->put('(:num)', [Users::class, 'update'], ['as' => 'users.update']);
        $routes->group('api', static function ($routes) {
            $routes->get('usuarios/atualizar-filtro', [Users::class, 'updateFilters'], ['as' => 'users.update_filters']);
            $routes->post('listar', [Users::class, 'list'], ['as' => 'users.list']);
            $routes->delete('(:num)', [Users::class, 'delete'], ['as' => 'users.delete']);
        });
    });

});
