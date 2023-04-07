<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['funcionario']], static function ($routes) {
    $routes->get('atividades', 'Home::index');
    $routes->get('atividades-scheduler', 'Home::index');

    $routes->get('estruturas', 'Home::index');
    $routes->get('cargos-funcoes', 'Home::index');

    $routes->get('job-descriptor', 'Home::index');
    $routes->get('job-descriptor-respondentes', 'Home::index', ['filter' => ['funcionario', 'module:JOBD,132']]);

    $routes->group('funcionarios', static function ($routes) {
        $routes->get('novo', 'Home::index');
        $routes->get('gerenciar', 'Home::index');
        $routes->get('importacao', 'Home::index');
        $routes->get('gestao-de-pessoal', 'Home::index');
        $routes->get('exames-periodicos', 'Home::index');
        $routes->get('afastamentos', 'Home::index');
        $routes->get('demissoes', 'Home::index');
        $routes->get('documentos', 'Home::index');
        $routes->get('aniversariantes', 'Home::index');
    });
    $routes->get('ead/funcionarios', 'Home::index');
    $routes->get('avaliacaoexp-avaliados/status/2', 'Home::index');
    $routes->get('avaliacaoexp-avaliados/status/1', 'Home::index');
    $routes->get('home/funcionarios', 'Home::index');

    $routes->get('requisicao-pessoal', 'Home::index');
    $routes->get('requisicao-pessoal-emails', 'Home::index');
    $routes->get('recrutamento-candidatos', 'Home::index');
    $routes->get('gestao-vagas', 'Home::index');
    $routes->get('vagas', 'Home::index');
    $routes->get('requisicao-pessoal-fontes', 'Home::index');
    $routes->get('requisicao-pessoal-candidatos', 'Home::index');
    $routes->get('requisicao-pessoal-estagios', 'Home::index');

    $routes->group('documentos', static function ($routes) {
        $routes->get('organizacao/gerenciar', 'Home::index');
        $routes->get('colaborador/gerenciar', 'Home::index');
    });

    $routes->group('ead', static function ($routes) {
        $routes->get('treinamento', 'Home::index');
        $routes->get('cursos/disponiveis', 'Home::index');
//        $routes->get('funcionarios', 'Home::index');
    });

    $routes->group('pesquisa', static function ($routes) {
        $routes->get('lifo', 'Home::index');
        $routes->get('jung', 'Home::index');
        $routes->get('eneagrama', 'Home::index');
        $routes->get('potencial-ninebox', view('manutencao'));

//        $routes->get('modelos-personalidade', 'Home::index');
        $routes->get('clima', 'Home::index');
        $routes->get('perfil', 'Home::index');
    });

    $routes->group('competencias', static function ($routes) {
        $routes->get('cargos', 'Home::index');
        $routes->get('avaliacao', 'Home::index');
        $routes->get('avaliador', 'Home::index');
    });

    $routes->get('avaliacaoexp-modelos', 'Home::index');
    $routes->get('home/funcionarios', 'Home::index');
    $routes->get('avaliacaoexp', 'Home::index');
    $routes->get('avaliacaoexp_avaliador/periodo', 'Home::index');
    $routes->get('avaliacaoexp_avaliados/status/2', 'Home::index');
    $routes->get('avaliacaoexp_avaliador/avaliacoes_periodicas', 'Home::index');
    $routes->get('avaliacaoexp_avaliador/desempenho', 'Home::index');
    $routes->get('avaliacaoexp_avaliados/status/1', 'Home::index');

    $routes->group('facilities', static function ($routes) {
        $routes->get('empresas', 'Home::index');
        $routes->get('estruturas', 'Home::index');
        $routes->get('modelos', 'Home::index');
        $routes->get('vistorias', 'Home::index');
        $routes->get('manutencoes', 'Home::index');
        $routes->get('contas-mensais', 'Home::index');
        $routes->get('ordens-servico', 'Home::index');
    });

    $routes->group('compras', static function ($routes) {
        $routes->get('fornecedores-prestadores', 'Home::index');
        $routes->get('orcamentos-entregas', 'Home::index');
        $routes->get('requisicoes-orcamentos', 'Home::index');
    });

    $routes->group('icom', static function ($routes) {
        $routes->get('produtos', 'Home::index');
        $routes->get('clientes', 'Home::index');
        $routes->get('propostas', 'Home::index');
        $routes->get('contratos', 'Home::index');
        $routes->get('modelos-propostas', view('manutencao'));
        $routes->get('recursos_apoio_cml', 'Home::index');

        $routes->get('sessoes-libras', 'Home::index');
        $routes->get('produtos', 'Home::index');
        $routes->get('clientes', 'Home::index');

        $routes->get('apontamento', 'Home::index');
        $routes->get('requisicao-pessoal', 'Home::index');
        $routes->get('recursos-apoio-sp', 'Home::index');
        $routes->get('recursos-apoio-op', 'Home::index');
        $routes->get('dimensoes-avaliacao', 'Home::index');
        $routes->get('dimensoes-parametros', 'Home::index');
        $routes->get('medicao-notas', 'Home::index');
    });

    $routes->get('relatorios-gestao', 'Home::index');

    $routes->get('pj/colaboradores', 'Home::index');

    $routes->get('home/acessarcurso/(:alpha)/(:num)', 'Home::index');

    $routes->group('st', static function ($routes) {
//        $routes->get('gestao-contratos', 'Home::index');
        $routes->get('apontamento', 'Home::index');
//        $routes->get('requisicao-pessoal', 'Home::index');
    });

    $routes->group('cd', static function ($routes) {
        $routes->get('apontamento', 'Home::index');
//        $routes->get('requisicao-pessoal', 'Home::index');
    });

    $routes->group('ei', static function ($routes) {
        $routes->get('apontamento', 'Home::index');
        $routes->get('requisicao-pessoal', 'Home::index');
        $routes->get('medicao-livro-ata', 'Home::index');
    });

    $routes->group('papd', static function ($routes) {
        $routes->get('atendimentos', 'Home::index');
        $routes->get('pacientes', 'Home::index');
        $routes->get('atividades-deficiencias', 'Home::index');
        $routes->get('requisicao-pessoal', 'Home::index');
        $routes->group('relatorios', static function ($routes) {
            $routes->get('medicao-mensal', 'Home::index');
            $routes->get('medicao-consolidada', 'Home::index');
            $routes->get('medicao-anual', 'Home::index');
        });
    });

//    $routes->get('backup', 'Home::index');
    $routes->get('log-usuarios', 'Home::index');
    $routes->get('paginas-visitadas', 'Home::index');
});
