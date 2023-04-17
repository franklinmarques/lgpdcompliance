<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Router\RouteCollection;

$routes->group('', ['filter' => ['empresa']], static function ($routes) {
    $routes->get('atividades-scheduler', 'Home::index', ['filter' => ['empresa', 'level']]);
    $routes->get('atividades-workflow', 'Home::index');
    $routes->get('atividades-workflow-boards', 'Home::index');
    $routes->get('atividades', 'Home::index');

    $routes->get('estruturas', 'Home::index');
    $routes->get('cargos-funcoes', 'Home::index');

    $routes->group('job-descriptor', static function ($routes) {
        $routes->get('/', 'JobDescriptor::index');
        $routes->post('atualizar-filtro', 'JobDescriptor::atualizarFiltro');
        $routes->post('ajax-list', 'JobDescriptor::ajaxList');
        $routes->post('adicionar-versao', 'JobDescriptor::adicionarVersao');
        $routes->post('montar-funcoes-referencia', 'JobDescriptor::montarFuncoesReferencia');
        $routes->post('montar-versoes-referencia', 'JobDescriptor::montarVersoesReferencia');
        $routes->post('ajax-versao-anterior', 'JobDescriptor::ajaxVersaoAnterior');
        $routes->get('ajax-edit', 'JobDescriptor::ajaxEdit');
        $routes->get('ajax-respondentes', 'JobDescriptor::ajaxRespondentes');
        $routes->post('ajax-add', 'JobDescriptor::ajaxAdd');
        $routes->post('ajax-update', 'JobDescriptor::ajaxUpdate');
        $routes->post('ajax-save-respondentes', 'JobDescriptor::ajaxSaveRespondentes');
        $routes->post('ajax-delete', 'JobDescriptor::ajaxDelete');
    });

    $routes->group('usuarios', static function ($routes) {
        $routes->get('/', 'Users::index', ['as' => 'users']);
        $routes->get('novo', 'Users::new', ['as' => 'users.new']);
        $routes->get('endereco-completo', 'Users::getFullAddress', ['as' => 'users.full_address']);
        $routes->get('cidades', 'Users::getCities', ['as' => 'users.cities']);
        $routes->get('filtrar-estruturas', 'Users::filterStructures', ['as' => 'users.filter_structures']);
        $routes->get('filtrar-cargo-funcao', 'Users::filterFunctions', ['as' => 'users.filter_functions']);
        $routes->get('editar/(:num)', 'Users::edit/$1', ['as' => 'users.edit']);
        $routes->post('/', 'Users::create', ['as' => 'users.create']);
        $routes->put('(:num)', 'Users::update/$1', ['as' => 'users.update']);
        $routes->group('api', static function ($routes) {
            $routes->get('usuarios/atualizar-filtro', 'Users::updateFilters', ['as' => 'users.update_filters']);
            $routes->post('listar', 'Users::list', ['as' => 'users.list']);
            $routes->delete('(:num)', 'Users::delete/$1', ['as' => 'users.delete']);
        });
    });

    $routes->group('funcionarios', static function ($routes) {
        $routes->get('novo', 'Home::index');
        $routes->get('gerenciar', 'Home::index');
        $routes->get('importacao', 'Home::index');
        $routes->get('gestao-de-pessoal', 'Home::index');
        $routes->get('exames-periodicos', 'Home::index');
        $routes->get('afastamentos', 'Home::index');
        $routes->get('admissoes', 'Home::index');
        $routes->get('demissoes', 'Home::index');
        $routes->get('documentos', 'Home::index');
        $routes->get('aniversariantes', 'Home::index');
    });
    $routes->get('ead/funcionarios', 'Home::index');
    $routes->get('avaliacaoexp-avaliados/status/2', 'Home::index');
    $routes->get('avaliacaoexp-avaliados/status/1', 'Home::index');
    $routes->get('home/funcionarios', 'Home::index');

    $routes->get('recrutamento-modelos', 'Home::index');
    $routes->get('requisicao-pessoal-emails', 'Home::index');
    $routes->get('recrutamento-candidatos', 'Home::index');
    $routes->get('gestao-vagas', 'Home::index');
    $routes->get('vagas', 'Home::index');
    $routes->get('requisicao-pessoal-fontes', 'Home::index');
    $routes->get('requisicao-pessoal-candidatos', 'Home::index');
    $routes->get('requisicao-pessoal-estagios', 'Home::index');

    $routes->get('requisicao-pessoal', 'Home::index');

    $routes->get('apontamentos', 'Home::index');
    $routes->get('geolocalizacao', 'Home::index');
//    $routes->get('faltas-atrasos', 'Home::index');
//    $routes->get('controle-frequencias', 'Home::index');

    $routes->group('ead', static function ($routes) {
        $routes->get('cursos/novo', 'Home::index');
        $routes->get('cursos', 'Home::index');
        $routes->get('clientes', 'Home::index');
        $routes->get('pilulas-conhecimento', 'Home::index');
        $routes->get('cursos_funcionario/index/(:any)', 'Home::index');
    });

    $routes->group('documentos', static function ($routes) {
        $routes->get('organizacao', 'Home::index');
        $routes->get('organizacao/gerenciar', 'Home::index');
    });

    $routes->group('pesquisa', static function ($routes) {
        $routes->get('modelos', 'Home::index');
        $routes->get('eneagrama', 'Home::index');
        $routes->get('jung', 'Home::index');
        $routes->get('lifo', 'Home::index');
//        $routes->get('potencial-ninebox', view('manutencao'));
    });

    $routes->group('competencias', static function ($routes) {
        $routes->group('relatorios', static function ($routes) {
            $routes->get('pdf_analise_comparativa/(:any)', 'Home::index');
            $routes->get('pdf_analise_gap/(:any)', 'Home::index');
            $routes->get('pdf_andamento/(:any)', 'Home::index');
            $routes->post('ajax_analise_comparativa', 'Home::index');
            $routes->post('ajax_andamento', 'Home::index');
            $routes->get('pdf_avaliado_avaliadores/(:any)/(:any)', 'Home::index');
            $routes->get('pdf_analise_comparativa/(:any)', 'Home::index');
            $routes->post('ajax_analise_comparativa', 'Home::index');
            $routes->get('pdf_analise_gap/(:any)/(:any)/(:any)', 'Home::index');
            $routes->get('pdf_andamento/(:any)', 'Home::index');
            $routes->get('pdf_avaliado_avaliadores/(:any)/(:any)/(:any)', 'Home::index');
            $routes->post('ajax_list/(:any)/(:any)', 'Home::index');
        });
        $routes->group('avaliados', static function ($routes) {
            $routes->post('ajax_avaliados/(:any)', 'Home::index');
            $routes->post('ajax_save', 'Home::index');
            $routes->post('ajax_edit', 'Home::index');
            $routes->get('novo/(:any)', 'Home::index');
            $routes->post('ajax_list/(:any)/(:any)', 'Home::index');
            $routes->post('ajax_delete', 'Home::index');
            $routes->post('ajax_avaliados/(:any)', 'Home::index');
        });
        $routes->group('avaliacao', static function ($routes) {
            $routes->get('/', 'Home::index');
            $routes->post('ajax_list/(:num)', 'Home::index');
            $routes->post('ajax_edit', 'Home::index');
            $routes->post('ajax_add', 'Home::index');
            $routes->post('ajax_update', 'Home::index');
            $routes->post('ajax_delete', 'Home::index');
            $routes->get('ajax_edit/(:any)', 'Home::index');
            $routes->post('ajax_add', 'Home::index');
            $routes->post('ajax_update', 'Home::index');
            $routes->post('ajax_delete', 'Home::index');
            $routes->get('ajax_edit/(:any)', 'Home::index');
            $routes->post('ajax_add', 'Home::index');
            $routes->post('ajax_update', 'Home::index');
            $routes->post('ajax_add/(:any)', 'Home::index');
        });
        $routes->group('avaliador', static function ($routes) {
            $routes->post('ajax_list/(:any)', 'Home::index');
            $routes->post('ajax_avaliados/(:any)/(:any)', 'Home::index');
            $routes->get('ajax_dimensao/(:any)/(:any)', 'Home::index');
            $routes->post('ajax_edit', 'Home::index');
            $routes->post('ajax_save', 'Home::index');
            $routes->post('ajax_delete', 'Home::index');
            $routes->get('ajax_tipo/(:any)/(:any)/(:any)', 'Home::index');
        });
        $routes->group('cargos', static function ($routes) {
            $routes->get('/', 'Home::index');
            $routes->get('ajax_edit/(:any)', 'Home::index');
            $routes->post('ajax_add', 'Home::index');
            $routes->post('ajax_update', 'Home::index');
            $routes->post('ajax_delete', 'Home::index');
            $routes->post('ajax_list/(:any)', 'Home::index');
            $routes->post('ajax_funcoes', 'Home::index');
            $routes->post('ajax_edit', 'Home::index');
            $routes->post('ajax_add', 'Home::index');
            $routes->post('ajax_update', 'Home::index');
            $routes->post('ajax_delete', 'Home::index');
            $routes->get('pdf_mapeamento/(:any)', 'Home::index');
            $routes->get('pdfCompetencias/(:any)/(:any)', 'Home::index');
        });
        $routes->group('tipo', static function ($routes) {
            $routes->get('tecnica/(:any)', 'Home::index');
            $routes->get('comportamental/(:any)', 'Home::index');
            $routes->get('index/(:any)', 'Home::index');
            $routes->post('ajax_list/(:any)/(:any)', 'Home::index');
            $routes->post('ajax_edit', 'Home::index');
            $routes->post('ajax_add', 'Home::index');
            $routes->post('ajax_update', 'Home::index');
            $routes->post('ajax_delete', 'Home::index');
        });
        $routes->group('dimensao', static function ($routes) {
            $routes->post('ajax_list/(:any)', 'Home::index');
            $routes->post('ajax_edit', 'Home::index');
            $routes->post('ajax_add', 'Home::index');
            $routes->post('ajax_update', 'Home::index');
            $routes->post('ajax_delete', 'Home::index');
        });
    });

    $routes->get('home/editarfuncionario/(:any)', 'Home::index');

    $routes->get('avaliacaoexp_modelos', 'Home::index');
    $routes->get('avaliacaoexp', 'Home::index');


    $routes->get('pesquisa/clima', 'Home::index');
    $routes->get('pesquisa/perfil', 'Home::index');
    $routes->get('pesquisa_modelos', 'Home::index');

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
        $routes->get('modelos-propostas', 'Home::index');

        $routes->get('sessoes-libras', 'Home::index');
        $routes->get('produtos', 'Home::index');
        $routes->get('clientes', 'Home::index');

        $routes->get('apontamento', 'Home::index');
        $routes->get('requisicao-pessoal', 'Home::index');
        $routes->get('recursos-apoio-sp', 'Home::index');
        $routes->get('recursos-apoio-op', 'Home::index');
        $routes->get('dimensoes-avaliacao', 'Home::index');
        $routes->get('dimensoes-parametros', 'Home::index');
    });

    $routes->get('relatorios-gestao', 'Home::index');

    $routes->get('pj/colaboradores', 'Home::index');

    $routes->get('home/acessarcurso/', 'Home::index');

    $routes->group('dimensionamento', static function ($routes) {
        $routes->get('estruturas', 'Home::index');
        $routes->get('equipes', 'Home::index');
        $routes->get('crono-analises', 'Home::index');
        $routes->get('plano-trabalho', 'Home::index');
        $routes->get('modelos-propostas', 'Home::index');
//        $routes->get('demo/supervisorio', 'Home::index');
//        $routes->get('demo/vista-geral', 'Home::index');
    });

    $routes->group('st', static function ($routes) {
        $routes->get('apontamento', 'Home::index');
        $routes->get('requisicao-pessoal', 'Home::index');
    });

    $routes->group('cd', static function ($routes) {
        $routes->group('apontamento', static function ($routes) {
            $routes->get('/', 'Home::index');
            $routes->post('atualizar-filtro', 'Home::index');
            $routes->post('ajax-novo-cuidador', 'Home::index');
            $routes->post('ajax-novo-matriculado', 'Home::index');
            $routes->post('ajax-config', 'Home::index');
            $routes->post('alocar-mes', 'Home::index');
            $routes->post('limpar-mes', 'Home::index');
            $routes->post('ajax-colaboradores', 'Home::index');
            $routes->post('ajax-edit-config', 'Home::index');
            $routes->post('ajax-save-config', 'Home::index');
            $routes->post('ajax-backup2', 'Home::index');
            $routes->post('ajax-save-cuidador', 'Home::index');
            $routes->post('ajax-save-matriculados', 'Home::index');
            $routes->post('ajax-delete-cuidador', 'Home::index');
        });
        $routes->group('alunos', static function ($routes) {
            $routes->get('importar', 'Home::index');
            $routes->post('importar-csv', 'Home::index');
            $routes->post('ajax-list', 'Home::index');
            $routes->post('atualizar-filtro', 'Home::index');
            $routes->post('ajax-estrutura', 'Home::index');
            $routes->post('atualizar-escolas', 'Home::index');
            $routes->post('atualizar-periodos', 'Home::index');
            $routes->post('ajax-edit', 'Home::index');
            $routes->post('ajax-add', 'Home::index');
            $routes->post('ajax-update', 'Home::index');
            $routes->post('ajax-delete', 'Home::index');
        });
        $routes->group('relatorios', static function ($routes) {
            $routes->get('index?(:any)', 'Home::index');
            $routes->get('escolas?(:any)', 'Home::index');
            $routes->get('insumos?(:any)', 'Home::index');
            $routes->get('resultados?(:any)', 'Home::index');
            $routes->get('resultados-diretorias?(:any)', 'Home::index');
            $routes->get('resultados-consolidados?(:any)', 'Home::index');
            $routes->get('pdf-cuidadores?(:any)', 'Home::index');
            $routes->get('pdf/(:any)', 'Home::index');
            $routes->get('pdf-escolas/(:any)', 'Home::index');
            $routes->get('pdf-insumos/(:any)', 'Home::index');
            $routes->get('pdf-resultados/(:any)', 'Home::index');
            $routes->get('pdf-resultados-diretorias/(:any)', 'Home::index');
            $routes->get('pdf-resultados-consolidados/(:any)', 'Home::index');
        });
        $routes->group('apontamento-eventos', static function ($routes) {
            $routes->post('ajax-list', 'Home::index');
            $routes->post('ajax-edit', 'Home::index');
            $routes->post('ajax-save', 'Home::index');
            $routes->post('replicar-por-status', 'Home::index');
            $routes->post('limpar-por-status', 'Home::index');
            $routes->post('salvar-cuidador-remanejado', 'Home::index');
            $routes->post('editar-cuidador-alocado', 'Home::index');
            $routes->post('salvar-cuidador-alocado', 'Home::index');
            $routes->post('ajax-delete', 'Home::index');
        });
        $routes->group('apontamento-materiais', static function ($routes) {
            $routes->post('ajax-list', 'Home::index');
            $routes->post('ajax-edit', 'Home::index');
            $routes->post('ajax-save', 'Home::index');
            $routes->post('ajax-delete', 'Home::index');
        });
        $routes->post('apontamento-funcionarios/ajax-list', 'Home::index');
        $routes->post('apontamento-escolas/ajax-list', 'Home::index');
        $routes->post('apontamento-postos/ajax-posto', 'Home::index');
        $routes->post('apontamento-colaboradores/novo', 'Home::index');
        $routes->group('colaboradores', static function ($routes) {
            $routes->post('get-colaboradores', 'Home::index');
            $routes->get('pdf/(:any)', 'Home::index');
            $routes->post('save-perfil/(:any)', 'Home::index');
        });
        $routes->group('diretorias', static function ($routes) {
            $routes->post('ajax-list', 'Home::index');
            $routes->post('atualizar-filtro', 'Home::index');
            $routes->post('ajax-estrutura', 'Home::index');
            $routes->post('ajax-edit', 'Home::index');
            $routes->post('ajax-unidades', 'Home::index');
            $routes->post('ajax-servicos', 'Home::index');
            $routes->post('ajax-reajuste', 'Home::index');
            $routes->post('ajax-add', 'Home::index');
            $routes->post('ajax-update', 'Home::index');
            $routes->post('save-unidades', 'Home::index');
            $routes->post('save-servicos', 'Home::index');
            $routes->post('save-reajuste', 'Home::index');
            $routes->post('ajax-delete', 'Home::index');
        });
        $routes->group('escolas', static function ($routes) {
            $routes->get('importar', 'Home::index');
            $routes->post('ajax-list', 'Home::index');
            $routes->post('atualizar-filtro', 'Home::index');
            $routes->post('ajax-edit', 'Home::index');
            $routes->post('ajax-add', 'Home::index');
            $routes->post('ajax-update', 'Home::index');
            $routes->post('ajax-delete', 'Home::index');
            $routes->post('importar-csv', 'Home::index');
        });
        $routes->group('eventos', static function ($routes) {
            $routes->get('pdf/(:any)', 'Home::index');
            $routes->post('ajax-list', 'Home::index');
            $routes->get('atualizar-filtro', 'Home::index');
        });
        $routes->get('colaboradores/editar-perfil/(:any)', 'Home::index');
        $routes->group('insumos', static function ($routes) {
            $routes->post('ajax-list', 'Home::index');
            $routes->post('ajax-edit', 'Home::index');
            $routes->post('ajax-add', 'Home::index');
            $routes->post('ajax-update', 'Home::index');
            $routes->post('ajax-delete', 'Home::index');
        });
        $routes->group('supervisores', static function ($routes) {
            $routes->post('ajax-list', 'Home::index');
            $routes->post('atualizar-supervisores', 'Home::index');
            $routes->post('atualizar-unidades', 'Home::index');
            $routes->post('atualizar-filtro', 'Home::index');
            $routes->post('ajax-edit', 'Home::index');
            $routes->post('ajax-save', 'Home::index');
            $routes->post('ajax-delete', 'Home::index');
        });
        $routes->get('requisicao-pessoal', 'Home::index');
    });

    $routes->post('avaliacaoexp_avaliados/edit_status', 'Home::index');
    $routes->post('apontamento_totalizacao/ajax_save', 'Home::index');
    $routes->get('apontamento_colaboradores/pdf', 'Home::index');

    $routes->get('pdi/gerenciar/(:any)', 'Home::index');

    $routes->group('ei', static function ($routes) {
        $routes->get('apontamento', 'Home::index');
        $routes->get('requisicao-pessoal', 'Home::index');
    });

    $routes->group('papd', static function ($routes) {
        $routes->get('pacientes', 'Home::index');
        $routes->get('atividades-deficiencias', 'Home::index');
        $routes->get('requisicao-pessoal', 'Home::index');
        $routes->group('relatorios', static function ($routes) {
            $routes->get('medicao-mensal', 'Home::index');
            $routes->get('medicao-consolidada', 'Home::index');
            $routes->get('medicao-anual', 'Home::index');
        });
    });

    $routes->group('cdh', static function ($routes) {
        $routes->view('apontamento', 'manutencao');
        $routes->view('requisicao-pessoal', 'manutencao');
    });

//    $routes->group('emtu', static function ($routes) {
//        $routes->get('apontamento', view('manutencao'));
//        $routes->get('requisicao-pessoal', view('manutencao'));
//    });

    $routes->group('adm-fin', static function ($routes) {
        $routes->get('apontamento', view('manutencao'));
        $routes->get('requisicao-pessoal', view('manutencao'));
    });

    $routes->group('gexec', static function ($routes) {
        $routes->get('apontamento', view('manutencao'));
        $routes->get('requisicao-pessoal', view('manutencao'));
    });

    $routes->get('gestao-processos', 'Home::index');
    $routes->get('backup', 'Home::index');
    $routes->get('log-usuarios', 'Home::index');
    $routes->get('paginas-visitadas', 'Home::index');
    $routes->get('documentos-termos', 'Home::index');

    $routes->get('gestao-implantacoes', 'Home::index');

    $routes->group('analises', static function ($routes) {
        $routes->get('ife', 'Home::index');
        $routes->get('efe', 'Home::index');
        $routes->get('swot', 'Home::index');
        $routes->get('cfe', 'Home::index');
        $routes->get('multicriterios', 'Home::index');
        $routes->get('percepcao', 'Home::index');
        $routes->get('adl', 'Home::index');
        $routes->get('lucratividade', 'Home::index');
        $routes->get('ge', 'Home::index');
        $routes->get('estrutura-industrias', view('manutencao'));
        $routes->get('forcas-competitivas', view('manutencao'));
        $routes->get('elasticidade-demanda', view('manutencao'));
        $routes->get('ponto-equilibrio', view('manutencao'));
        $routes->get('tomada-decisao', view('manutencao'));
        $routes->get('maturidade-digital', view('manutencao'));
        $routes->get('matriz-bcg', view('manutencao'));
        $routes->get('matriz-ciclo-vida-portifolio', view('manutencao'));
        $routes->get('estrutura-industrias', view('manutencao'));
//        $routes->get('grupos', view('manutencao'));
    });
});
