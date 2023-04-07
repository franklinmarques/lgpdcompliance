<?php

return [
    [
        'title' => 'Início',
        'icon' => 'house',
        'url' => '/',
    ],
    [
        'title' => 'Comitês de Gestão',
        'icon' => 'users',
        'children' => [
            [
                'title' => 'Comitê de Compliance',
                'url' => 'comite-de-compliance',
            ],
            [
                'title' => 'Comitê de SGSI',
                'url' => 'comite-de-sgsi',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Escopo',
        'icon' => 'house',
        'children' => [
            [
                'title' => 'Estrututa Empresarial',
                'url' => 'estrutura-empresarial',
            ],
            [
                'title' => 'Estrututa Departamental',
                'url' => 'estrutura-departamental',
            ],
            [
                'title' => 'Estrututa de Cargos e Funções',
                'url' => 'estrutura-funcional',
            ],
            [
                'title' => 'Estrututa Normativa',
                'url' => 'estrutura-normativa',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Compliance',
        'icon' => 'house',
        'children' => [
            [
                'title' => 'Mapeamento de Processos',
                'url' => 'estrutura-processual',
            ],
            [
                'title' => 'Análise de Riscos de Processo',
                'url' => 'analise-de-riscos-de-processo',
            ],
            [
                'title' => 'Gestão de Direitos dos Titulares',
                'url' => 'gestao-de-direitos-dos-titulares',
            ],
            [
                'title' => 'Gestão de Não-Conformidades',
                'children' => [
                    [
                        'title' => 'Mapa de Não-Conformidades',
                        'url' => 'mapa-de-nao-conformidades',
                    ],
                    [
                        'title' => 'Cadastro de Não-Conformidades',
                        'url' => 'mapa-de-nao-conformidades/novo',
                    ],
                ],
            ],
            [
                'title' => 'Gestão de Riscos',
                'children' => [
                    [
                        'title' => 'Gestão de Vulnerabilidades',
                        'url' => 'gestao-de-vulnerabilidades',
                    ],
                    [
                        'title' => 'Gestão de Incidentes e Ameaças',
                        'url' => 'gestao-de-incidentes-e-ameacas',
                    ],
                ],
            ],
            [
                'title' => 'Auditoria de Terceiros',
                'url' => 'auditoria-de-terceiros',
            ],
            [
                'title' => 'Programas de Capacitação',
                'url' => 'programas-de-capacitacao',
            ],
            [
                'title' => 'Gestão Documental',
                'url' => 'gestao-documental',
            ],
        ],
    ],
    [
        'title' => 'Gestão da Plataforma',
        'icon' => 'house',
        'children' => [
            [
                'title' => 'Gestão de Usuários',
                'url' => 'usuarios',
            ],
        ],
    ],
];
