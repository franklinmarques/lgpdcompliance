<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['candidato_externo']], static function ($routes) {
    $routes->get('atividades', 'Home::index');
    $routes->get('atividades-scheduler', 'Home::index');

    $routes->group('funcionarios', static function ($routes) {
        $routes->get('novo', 'Home::index');
        $routes->get('gerenciar', 'Home::index');
        $routes->get('importacao', 'Home::index');
        $routes->get('gestao-de-pessoal', 'Home::index');
        $routes->get('exames-periodicos', 'Home::index');
        $routes->get('afastamentos', 'Home::index');
        $routes->get('demissoes', 'Home::index');
        $routes->get('aniversariantes', 'Home::index');
    });
    $routes->get('ead/funcionarios', 'Home::index');
    $routes->get('avaliacaoexp-avaliados/status/2', 'Home::index');
    $routes->get('avaliacaoexp-avaliados/status/1', 'Home::index');
    $routes->get('home/funcionarios', 'Home::index');

    $routes->get('recrutamento-modelos', 'Home::index');
    $routes->get('requisicao_pessoal-emails', 'Home::index');
    $routes->get('recrutamento-candidatos', 'Home::index');
    $routes->get('gestao-vagas', 'Home::index');
    $routes->get('vagas', 'Home::index');
    $routes->get('requisicao-pessoal-fontes', 'Home::index');
    $routes->get('requisicao-pessoal-candidatos', 'Home::index');
    $routes->get('requisicao-pessoal-estagios', 'Home::index');
    $routes->get('requisicao-pessoal-cargos', 'Home::index');

    $routes->get('requisicao-pessoal', 'Home::index');

    $routes->group('ead', static function ($routes) {
        $routes->get('treinamento', 'Home::index');
        $routes->get('cursos/disponiveis', 'Home::index');
    });

    $routes->group('recrutamento/testes', static function ($routes) {
        $routes->get('matematica', 'Home::index');
        $routes->get('raciocinio-logico', 'Home::index');
        $routes->get('portugues', 'Home::index');
        $routes->get('lideranca', 'Home::index');
        $routes->get('personalidade-eneagrama', 'Home::index');
        $routes->get('personalidade-jung', 'Home::index');
        $routes->get('personalidade-lifo', 'Home::index');
        $routes->get('digitacao', 'Home::index');
//        $routes->get('interpretacao', 'Home::index');
        $routes->get('entrevista', 'Home::index');
        $routes->get('preferencias', 'Home::index');
    });

    $routes->get('candidato-vagas', 'Home::index');

    $routes->get('recrutamento-candidatos/meu-perfil', 'Home::index');

    $routes->get('candidato/processos-seletivos', 'Home::index');

    $routes->get('facilities/ordens-servico', 'Home::index');
});
