<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\ScopeManagement\BusinessGroup;
use App\Controllers\ScopeManagement\DepartmentalStructure;
use App\Controllers\ScopeManagement\FunctionalStructure;
use App\Controllers\ScopeManagement\JobStructure;
use App\Controllers\ScopeManagement\NormativeStructure;
use App\Controllers\ScopeManagement\ResponsibilityMatrixes;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('estrutura-empresarial', static function ($routes) {
        $routes->get('/', [BusinessGroup::class, 'index'], ['as' => 'business_group']);
        $routes->group('api', static function ($routes) {
            $routes->get('atualizar-filtro', [BusinessGroup::class, 'updateFilters'], ['as' => 'business_group.update_filters']);
            $routes->post('listar-grupos', [BusinessGroup::class, 'listGroups'], ['as' => 'business_group.list_groups']);
            $routes->post('listar-unidades', [BusinessGroup::class, 'listUnits'], ['as' => 'business_group.list_units']);
            $routes->get('grupo/(:num)', [BusinessGroup::class, 'editGroup'], ['as' => 'business_group.edit_group']);
            $routes->post('grupo', [BusinessGroup::class, 'createGroup'], ['as' => 'business_group.create_group']);
            $routes->put('grupo/(:num)', [BusinessGroup::class, 'updateGroup'], ['as' => 'business_group.update_group']);
            $routes->delete('grupo/(:num)', [BusinessGroup::class, 'deleteGroup'], ['as' => 'business_group.delete_group']);
            $routes->get('nova-unidade', [BusinessGroup::class, 'newUnit'], ['as' => 'business_group.new_unit']);
            $routes->get('unidade/(:num)', [BusinessGroup::class, 'editUnit'], ['as' => 'business_group.edit_unit']);
            $routes->post('unidade', [BusinessGroup::class, 'createUnit'], ['as' => 'business_group.create_unit']);
            $routes->put('unidade/(:num)', [BusinessGroup::class, 'updateUnit'], ['as' => 'business_group.update_unit']);
            $routes->delete('unidade/(:num)', [BusinessGroup::class, 'deleteUnit'], ['as' => 'business_group.delete_unit']);
        });
    });

    $routes->group('estrutura-funcional', static function ($routes) {
        $routes->get('/', [FunctionalStructure::class, 'index'], ['as' => 'functional_structure']);
        $routes->group('api', static function ($routes) {
            $routes->get('atualizar-filtro', [FunctionalStructure::class, 'updateFilters'], ['as' => 'functional_structure.update_filters']);
            $routes->post('listar', [FunctionalStructure::class, 'list'], ['as' => 'functional_structure.list']);
            $routes->post('listar-funcoes', [FunctionalStructure::class, 'listFunctions'], ['as' => 'functional_structure.list_functions']);
            $routes->get('cargo/(:num)', [FunctionalStructure::class, 'editOffice'], ['as' => 'functional_structure.edit_office']);
            $routes->post('cargo', [FunctionalStructure::class, 'createOffice'], ['as' => 'functional_structure.create_office']);
            $routes->put('cargo/(:num)', [FunctionalStructure::class, 'updateOffice'], ['as' => 'functional_structure.update_office']);
            $routes->delete('cargo/(:num)', [FunctionalStructure::class, 'deleteOffice'], ['as' => 'functional_structure.delete_office']);
            $routes->get('nova-funcao', [FunctionalStructure::class, 'newFunction'], ['as' => 'functional_structure.new_function']);
            $routes->get('funcao/(:num)', [FunctionalStructure::class, 'editFunction'], ['as' => 'functional_structure.edit_function']);
            $routes->post('funcao', [FunctionalStructure::class, 'createFunction'], ['as' => 'functional_structure.create_function']);
            $routes->put('funcao/(:num)', [FunctionalStructure::class, 'updateFunction'], ['as' => 'functional_structure.update_function']);
            $routes->delete('funcao/(:num)', [FunctionalStructure::class, 'deleteFunction'], ['as' => 'functional_structure.delete_function']);
        });
    });

    $routes->group('estrutura-departamental', static function ($routes) {
        $routes->get('/', [DepartmentalStructure::class, 'index'], ['as' => 'departmental_structure']);
        $routes->group('api', static function ($routes) {
            $routes->get('atualizar-filtro', [DepartmentalStructure::class, 'updateFilters'], ['as' => 'departmental_structure.update_filters']);
            $routes->post('listar-departamentos', [DepartmentalStructure::class, 'listDepartments'], ['as' => 'departmental_structure.list_departments']);
            $routes->post('listar-areas', [DepartmentalStructure::class, 'listAreas'], ['as' => 'departmental_structure.list_areas']);
            $routes->post('listar-setores', [DepartmentalStructure::class, 'listSectors'], ['as' => 'departmental_structure.list_sectors']);
            $routes->post('listar-processos', [DepartmentalStructure::class, 'listProcesses'], ['as' => 'departmental_structure.list_processes']);
            $routes->get('departamento/(:num)', [DepartmentalStructure::class, 'editDepartment'], ['as' => 'departmental_structure.edit_department']);
            $routes->post('departamento', [DepartmentalStructure::class, 'createDepartment'], ['as' => 'departmental_structure.create_department']);
            $routes->put('departamento/(:num)', [DepartmentalStructure::class, 'updateDepartment'], ['as' => 'departmental_structure.update_department']);
            $routes->delete('departamento/(:num)', [DepartmentalStructure::class, 'deleteDepartment'], ['as' => 'departmental_structure.delete_department']);
            $routes->get('area/(:num)', [DepartmentalStructure::class, 'editArea'], ['as' => 'departmental_structure.edit_area']);
            $routes->post('area', [DepartmentalStructure::class, 'createArea'], ['as' => 'departmental_structure.create_area']);
            $routes->put('area/(:num)', [DepartmentalStructure::class, 'updateArea'], ['as' => 'departmental_structure.update_area']);
            $routes->delete('area/(:num)', [DepartmentalStructure::class, 'deleteArea'], ['as' => 'departmental_structure.delete_area']);
            $routes->get('setor/(:num)', [DepartmentalStructure::class, 'editSector'], ['as' => 'departmental_structure.edit_sector']);
            $routes->post('setor', [DepartmentalStructure::class, 'createSector'], ['as' => 'departmental_structure.create_sector']);
            $routes->put('setor/(:num)', [DepartmentalStructure::class, 'updateSector'], ['as' => 'departmental_structure.update_sector']);
            $routes->delete('setor/(:num)', [DepartmentalStructure::class, 'deleteSector'], ['as' => 'departmental_structure.delete_sector']);
        });
    });

    /*$routes->group('estrutura-de-cargos', static function ($routes) {
        $routes->get('/', [JobStructure::class, 'index'], ['as' => 'job_structure']);
        $routes->group('api', static function ($routes) {
            $routes->get('atualizar-filtro', [JobStructure::class, 'updateFilters'], ['as' => 'job_structure.update_filters']);
            $routes->post('listar', [JobStructure::class, 'list'], ['as' => 'job_structure.list']);
            $routes->get('adicionar-versao', [JobStructure::class, 'addVersion'], ['as' => 'job_structure.add_version']);
            $routes->get('montar-funcoes-referencia', [JobStructure::class, 'assembleReferenceFunctions'], ['as' => 'job_structure.assemble_reference_functions']);
            $routes->get('montar-versoes-referencia', [JobStructure::class, 'assembleReferenceVersions'], ['as' => 'job_structure.assemble_reference_versions']);
            $routes->get('versao-anterior', [JobStructure::class, 'previousVersion'], ['as' => 'job_structure.previous_version']);
            $routes->get('editar/(:num)', [JobStructure::class, 'edit'], ['as' => 'job_structure.edit']);
            $routes->get('editar-respondentes/(:num)', [JobStructure::class, 'editRespondents'], ['as' => 'job_structure.edit_respondents']);
            $routes->post('add', [JobStructure::class, 'create'], ['as' => 'job_structure.create']);
            $routes->put('update', [JobStructure::class, 'update'], ['as' => 'job_structure.update']);
            $routes->post('save-respondentes', [JobStructure::class, 'saveRespondents'], ['as' => 'job_structure.save_respondents']);
            $routes->delete('delete/(:num)', [JobStructure::class, 'delete'], ['as' => 'job_structure.delete']);
        });
    });*/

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
        $routes->delete('atribuicoes/(:num)', [ResponsibilityMatrixes::class, 'deleteAssignments'], ['as' => 'responsibility_matrixes.delete_assignments']);
    });

});
