<?php

/**
 * @var RouteCollection $routes
 */

use App\Controllers\Backlogs;
use App\Controllers\Companies;
use App\Controllers\DocumentTypes;
use App\Controllers\Libraries;
use App\Controllers\Platform\Backups;
use App\Controllers\Platform\Histories;
use App\Controllers\Platform\Logs;
use App\Controllers\Platform\Processes;
use App\Controllers\TrainingPrograms\TrainingAlocations;
use App\Controllers\TrainingPrograms\Trainings;
use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['administrador']], static function ($routes) {

    $routes->group('lista-de-pendencias', static function ($routes) {
        $routes->get('/', [Backlogs::class, 'index']);
    });

    $routes->group('biblioteca', static function ($routes) {
        $routes->get('/', [Libraries::class, 'index'], ['as' => 'libraries']);
        $routes->post('listar', [Libraries::class, 'list'], ['as' => 'libraries.list']);
        $routes->get('nova', [Libraries::class, 'new'], ['as' => 'libraries.new']);
        $routes->get('(:num)', [Libraries::class, 'edit'], ['as' => 'libraries.edit']);
        $routes->post('/', [Libraries::class, 'create'], ['as' => 'libraries.create']);
        $routes->put('(:num)', [Libraries::class, 'update'], ['as' => 'libraries.update']);
        $routes->delete('(:num)', [Libraries::class, 'delete'], ['as' => 'libraries.delete']);
    });

    $routes->group('empresas', static function ($routes) {
        $routes->get('/', [Companies::class, 'index']);
    });

    $routes->group('programas-de-capacitacao', static function ($routes) {
        $routes->get('treinamentos', [Trainings::class, 'index']);
        $routes->get('alocacao-de-treinamentos', [TrainingAlocations::class, 'index']);
    });

    $routes->group('tipos-de-documentos', static function ($routes) {
        $routes->get('/', [DocumentTypes::class, 'index'], ['as' => 'document_types']);
        $routes->post('listar', [DocumentTypes::class, 'list'], ['as' => 'document_types.list']);
        $routes->get('(:num)', [DocumentTypes::class, 'edit'], ['as' => 'document_types.edit']);
        $routes->post('/', [DocumentTypes::class, 'create'], ['as' => 'document_types.create']);
        $routes->put('(:num)', [DocumentTypes::class, 'update'], ['as' => 'document_types.update']);
        $routes->delete('(:num)', [DocumentTypes::class, 'delete'], ['as' => 'document_types.delete']);
    });

    $routes->group('gestao-da-plataforma', static function ($routes) {
        $routes->get('processos', [Processes::class, 'index']);
        $routes->get('backups', [Backups::class, 'index']);
        $routes->get('logs', [Logs::class, 'index']);
        $routes->get('historico', [Histories::class, 'index']);
    });
});
