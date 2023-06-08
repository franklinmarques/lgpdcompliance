<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Compliance\AuditPlatforms;
use App\Controllers\Compliance\Documents;
use App\Controllers\Compliance\Incidents;
use App\Controllers\Compliance\ProcessesMapping;
use App\Controllers\Compliance\ReceivedAudits;
use App\Controllers\Compliance\RightHolders;
use App\Controllers\Compliance\Risks;
use App\Controllers\Compliance\SupplierAudits;
use App\Controllers\Compliance\Threats;
use App\Controllers\Compliance\TrainingPrograms;
use App\Controllers\Compliance\Vulnerabilities;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {

    $routes->group('mapeamento-de-processos', static function ($routes) {
        $routes->get('/', [ProcessesMapping::class, 'index'], ['as' => 'processes_mapping']);
        $routes->get('data-mapping/(:num)', [ProcessesMapping::class, 'dataMapping'], ['as' => 'processes_mapping.data_mapping']);
        $routes->post('data-mapping', [ProcessesMapping::class, 'saveDataMapping'], ['as' => 'processes_mapping.data_mapping_save']);
        $routes->delete('data-mapping/delete/(:num)', [ProcessesMapping::class, 'deleteDataMapping'], ['as' => 'processes_mapping.data_mapping_delete']);
        $routes->group('api', static function ($routes) {
            $routes->get('atualizar-filtro', [ProcessesMapping::class, 'updateFilters'], ['as' => 'processes_mapping.update_filters']);
            $routes->get('editar-estruturas', [ProcessesMapping::class, 'editStructures'], ['as' => 'processes_mapping.edit_structures']);
            $routes->post('listar', [ProcessesMapping::class, 'list'], ['as' => 'processes_mapping.list']);
            $routes->get('processo', [ProcessesMapping::class, 'new'], ['as' => 'processes_mapping.new']);
            $routes->get('processo/(:num)', [ProcessesMapping::class, 'edit'], ['as' => 'processes_mapping.edit']);
            $routes->post('processo', [ProcessesMapping::class, 'create'], ['as' => 'processes_mapping.create']);
            $routes->put('processo/(:num)', [ProcessesMapping::class, 'update'], ['as' => 'processes_mapping.update']);
            $routes->delete('processo/(:num)', [ProcessesMapping::class, 'delete'], ['as' => 'processes_mapping.delete']);
        });
    });

    $routes->group('gestao-de-direitos-dos-titulares', static function ($routes) {
        $routes->get('/', [RightHolders::class, 'index'], ['as' => 'right_holders']);
//        $routes->group('api', static function ($routes) {
        $routes->get('atualizar-filtro', [RightHolders::class, 'updateFilters'], ['as' => 'right_holders.update_filters']);
        $routes->post('listar', [RightHolders::class, 'list'], ['as' => 'right_holders.list']);
        $routes->get('nova', [RightHolders::class, 'new'], ['as' => 'right_holders.new']);
        $routes->get('(:num)', [RightHolders::class, 'edit'], ['as' => 'right_holders.edit']);
        $routes->post('/', [RightHolders::class, 'create'], ['as' => 'right_holders.create']);
        $routes->put('(:num)', [RightHolders::class, 'update'], ['as' => 'right_holders.update']);
        $routes->delete('(:num)', [RightHolders::class, 'delete'], ['as' => 'right_holders.delete']);
//        });
    });

    $routes->group('gestao-de-vulnerabilidades', static function ($routes) {
        $routes->get('/', [Vulnerabilities::class, 'index'], ['as' => 'vulnerabilities']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [Vulnerabilities::class, 'list'], ['as' => 'vulnerabilities.list']);
        $routes->get('map/(:num)', [Vulnerabilities::class, 'edit'], ['as' => 'vulnerabilities.edit']);
        $routes->get('gestao/(:num)', [Vulnerabilities::class, 'editManagement'], ['as' => 'vulnerabilities.edit_management']);
        $routes->get('tratamento/(:num)', [Vulnerabilities::class, 'editTreatment'], ['as' => 'vulnerabilities.edit_treatment']);
        $routes->post('map', [Vulnerabilities::class, 'create'], ['as' => 'vulnerabilities.create']);
        $routes->put('map/(:num)', [Vulnerabilities::class, 'update'], ['as' => 'vulnerabilities.update']);
        $routes->post('gestao', [Vulnerabilities::class, 'saveManagement'], ['as' => 'vulnerabilities.save_management']);
        $routes->post('tratamento', [Vulnerabilities::class, 'saveTreatment'], ['as' => 'vulnerabilities.save_treatment']);
        $routes->delete('map/(:num)', [Vulnerabilities::class, 'delete'], ['as' => 'vulnerabilities.delete']);
        $routes->delete('gestao/(:num)', [Vulnerabilities::class, 'deleteManagement'], ['as' => 'vulnerabilities.delete_management']);
        $routes->delete('tratamento/(:num)', [Vulnerabilities::class, 'deleteTreatment'], ['as' => 'vulnerabilities.delete_treatment']);
//        });
    });

    $routes->group('gestao-de-ameacas', static function ($routes) {
        $routes->get('/', [Threats::class, 'index'], ['as' => 'threats']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [Threats::class, 'list'], ['as' => 'threats.list']);
        $routes->get('map/(:num)', [Threats::class, 'edit'], ['as' => 'threats.edit']);
        $routes->get('gestao/(:num)', [Threats::class, 'editManagement'], ['as' => 'threats.edit_management']);
        $routes->get('tratamento/(:num)', [Threats::class, 'editTreatment'], ['as' => 'threats.edit_treatment']);
        $routes->post('map', [Threats::class, 'create'], ['as' => 'threats.create']);
        $routes->put('map/(:num)', [Threats::class, 'update'], ['as' => 'threats.update']);
        $routes->post('gestao', [Threats::class, 'saveManagement'], ['as' => 'threats.save_management']);
        $routes->post('tratamento', [Threats::class, 'saveTreatment'], ['as' => 'threats.save_treatment']);
        $routes->delete('map/(:num)', [Threats::class, 'delete'], ['as' => 'threats.delete']);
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

    $routes->group('analise-de-riscos', static function ($routes) {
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

    $routes->group('programas-de-capacitacao', static function ($routes) {
        $routes->get('/', [TrainingPrograms::class, 'index'], ['as' => 'training_programs']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [TrainingPrograms::class, 'list'], ['as' => 'training_programs.list']);
        $routes->get('novo', [TrainingPrograms::class, 'new'], ['as' => 'training_programs.new']);
        $routes->get('(:num)', [TrainingPrograms::class, 'edit'], ['as' => 'training_programs.edit']);
        $routes->get('filtrar-estruturaas', [TrainingPrograms::class, 'filterStructures'], ['as' => 'training_programs.filter_structures']);
        $routes->get('arquivo-programa/(:num)', [TrainingPrograms::class, 'showProgramFile'], ['as' => 'training_programs.show_program_file']);
        $routes->get('arquivo-participantes/(:num)', [TrainingPrograms::class, 'showParticipantsFile'], ['as' => 'training_programs.show_participants_file']);
        $routes->post('/', [TrainingPrograms::class, 'create'], ['as' => 'training_programs.create']);
        $routes->put('(:num)', [TrainingPrograms::class, 'update'], ['as' => 'training_programs.update']);
        $routes->post('participantes/(:num)', [TrainingPrograms::class, 'saveParticipants'], ['as' => 'training_programs.save_participants']);
        $routes->delete('(:num)', [TrainingPrograms::class, 'delete'], ['as' => 'training_programs.delete']);
//        });
    });

    $routes->group('auditorias-recebidas', static function ($routes) {
        $routes->get('/', [ReceivedAudits::class, 'index'], ['as' => 'received_audits']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [ReceivedAudits::class, 'list'], ['as' => 'received_audits.list']);
        $routes->get('(:num)', [ReceivedAudits::class, 'edit'], ['as' => 'received_audits.edit']);
        $routes->get('detalhes/(:num)', [ReceivedAudits::class, 'edit'], ['as' => 'received_audits.edit_details']);
        $routes->post('/', [ReceivedAudits::class, 'create'], ['as' => 'received_audits.create']);
        $routes->put('(:num)', [ReceivedAudits::class, 'update'], ['as' => 'received_audits.update']);
        $routes->post('detalhes/(:num)', [ReceivedAudits::class, 'updateDetails'], ['as' => 'received_audits.update_details']);
        $routes->delete('(:num)', [ReceivedAudits::class, 'delete'], ['as' => 'received_audits.delete']);
//        });
    });

    $routes->group('auditorias-de-fornecedores', static function ($routes) {
        $routes->get('/', [SupplierAudits::class, 'index'], ['as' => 'supplier_audits']);
//        $routes->group('api', static function ($routes) {
        $routes->post('listar', [SupplierAudits::class, 'list'], ['as' => 'supplier_audits.list']);
        $routes->get('(:num)', [SupplierAudits::class, 'edit'], ['as' => 'supplier_audits.edit']);
        $routes->get('detalhes/(:num)', [SupplierAudits::class, 'edit'], ['as' => 'supplier_audits.edit_details']);
        $routes->post('/', [SupplierAudits::class, 'create'], ['as' => 'supplier_audits.create']);
        $routes->put('(:num)', [SupplierAudits::class, 'update'], ['as' => 'supplier_audits.update']);
        $routes->post('detalhes/(:num)', [SupplierAudits::class, 'updateDetails'], ['as' => 'supplier_audits.update_details']);
        $routes->delete('(:num)', [SupplierAudits::class, 'delete'], ['as' => 'supplier_audits.delete']);
//        });
    });

    $routes->group('gestao-de-documentos', static function ($routes) {
        $routes->get('/', [Documents::class, 'index'], ['as' => 'documents']);
        $routes->post('listar', [Documents::class, 'list'], ['as' => 'documents.list']);
        $routes->get('novo', [Documents::class, 'new'], ['as' => 'documents.new']);
        $routes->get('(:num)', [Documents::class, 'edit'], ['as' => 'documents.edit']);
        $routes->get('filtrar-estruturaas', [Documents::class, 'filterStructures'], ['as' => 'documents.filter_structures']);
        $routes->post('/', [Documents::class, 'create'], ['as' => 'documents.create']);
        $routes->put('(:num)', [Documents::class, 'update'], ['as' => 'documents.update']);
        $routes->delete('(:num)', [Documents::class, 'delete'], ['as' => 'documents.delete']);
    });

    $routes->group('plataformas-de-auditorias', static function ($routes) {
        $routes->get('/', [AuditPlatforms::class, 'index'], ['as' => 'audit_platforms']);
        $routes->post('listar', [AuditPlatforms::class, 'list'], ['as' => 'audit_platforms.list']);
        $routes->get('(:num)', [AuditPlatforms::class, 'edit'], ['as' => 'audit_platforms.edit']);
        $routes->post('/', [AuditPlatforms::class, 'create'], ['as' => 'audit_platforms.create']);
        $routes->put('(:num)', [AuditPlatforms::class, 'update'], ['as' => 'audit_platforms.update']);
        $routes->delete('(:num)', [AuditPlatforms::class, 'delete'], ['as' => 'audit_platforms.delete']);
    });

});
