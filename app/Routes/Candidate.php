<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['candidato']], static function ($routes) {
    $routes->group('recrutamento/testes', static function ($routes) {
        $routes->get('matematica', 'Home::index');
        $routes->get('raciocinio-logico', 'Home::index');
        $routes->get('portugues', 'Home::index');
        $routes->get('personalidade-eneagrama', 'Home::index');
        $routes->get('personalidade-jung', 'Home::index');
        $routes->get('personalidade-lifo', 'Home::index');
        $routes->get('digitacao', 'Home::index');
//        $routes->get('interpretacao', 'Home::index');
        $routes->get('entrevista', 'Home::index');
        $routes->get('preferencias', 'Home::index');
    });

    $routes->group('candidato', static function ($routes) {
        $routes->group('cadastro', static function ($routes) {
            $routes->get('/', 'Home::index');
            $routes->get('excluir', 'Home::index');
            $routes->post('ajax-list', 'Home::index');
            $routes->post('ajax-list-documentos', 'Home::index');
            $routes->post('ajax-list-testes', 'Home::index');
            $routes->post('ajax-cidades', 'Home::index');
            $routes->post('candidatar', 'Home::index');
            $routes->post('descandidatar', 'Home::index');
            $routes->post('editar-documento', 'Home::index');
            $routes->post('salvar-documento', 'Home::index');
            $routes->post('excluir-documento', 'Home::index');
        });

        $routes->group('painel-de-vagas', static function ($routes) {
            $routes->get('/', 'Home::index');
            $routes->post('ajax-list', 'Home::index');
            $routes->post('ajax-list-documentos', 'Home::index');
            $routes->post('ajax-list-testes', 'Home::index');
            $routes->post('ajax-cidades', 'Home::index');
            $routes->post('candidatar', 'Home::index');
            $routes->post('descandidatar', 'Home::index');
            $routes->post('editar-documento', 'Home::index');
            $routes->post('salvar-documento', 'Home::index');
            $routes->post('excluir-documento', 'Home::index');
        });

        $routes->group('processos-seletivos', static function ($routes) {
            $routes->get('/', 'Home::index');
            $routes->post('ajax-list', 'Home::index');
            $routes->post('ajax-list-documentos', 'Home::index');
            $routes->post('ajax-list-testes', 'Home::index');
            $routes->post('ajax-cidades', 'Home::index');
            $routes->post('candidatar', 'Home::index');
            $routes->post('descandidatar', 'Home::index');
            $routes->post('editar-documento', 'Home::index');
            $routes->post('salvar-documento', 'Home::index');
            $routes->post('excluir-documento', 'Home::index');
        });
    });

    $routes->group('vagas', static function ($routes) {
        $routes->get('consultar-cep', 'Home::index');
        $routes->get('visualizar-detalhes', 'Home::index');
    });

//    $routes->get('candidato-testes/(:any)/(:num)', 'Home::index');
    $routes->group('recrutamento-presencial-testes', static function ($routes) {
        $routes->post('verificar-teste/(:num)', 'Home::index');
        $routes->get('(:any)/(:num)', 'Home::index');
    });
});
