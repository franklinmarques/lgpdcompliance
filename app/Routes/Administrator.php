<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['administrador']], static function ($routes) {
    $routes->get('atividades', 'Home::index');

    $routes->group('biblioteca', static function ($routes) {
        $routes->get('nova', 'Home::index');
        $routes->get('gerenciar', 'Home::index');
    });

    $routes->group('empresas', static function ($routes) {
        $routes->get('nova', 'Home::index');
        $routes->get('gerenciar', 'Home::index');
    });

    $routes->group('ead', static function ($routes) {
        $routes->get('cursos', 'Home::index');
        $routes->get('cursos/novo', 'Home::index');
        $routes->get('funcionarios', 'Home::index');
    });

    $routes->group('tipos-documentos', static function ($routes) {
        $routes->get('novo', 'Home::index');
        $routes->get('gerenciar', 'Home::index');
    });

//    $routes->group('captacao-colaboradores', static function ($routes) {
//        $routes->get('periodo-experiencia', view('manutencao'));
//        $routes->get('integracao-colaboradores', view('manutencao'));
//        $routes->get('processo-desligamento', view('manutencao'));
//        $routes->get('recrutamento-selecao', view('manutencao'));
//    });

    $routes->group('st', static function ($routes) {
        $routes->get('apontamento', 'Home::index');
        $routes->get('detalhes-eventos', 'Home::index');
        $routes->get('eventos', 'Home::index');
        $routes->get('contratos', 'Home::index');
        $routes->get('postos', 'Home::index');
    });

    $routes->group('cd', static function ($routes) {
        $routes->get('apontamento', 'Home::index');
    });

    $routes->group('papd', static function ($routes) {
        $routes->get('pacientes', 'Home::index');
        $routes->get('atividades-deficiencias', 'Home::index');
        $routes->get('relatorios/medicao-mensal', 'Home::index');
        $routes->get('relatorios/medicao-consolidada', 'Home::index');
        $routes->get('requisicao-pessoal', 'Home::index');
    });

    $routes->get('gestao-processos', 'Home::index');
    $routes->get('backup', 'Home::index');
    $routes->get('log-usuarios', 'Home::index');
    $routes->get('paginas-visitadas', 'Home::index');
});
