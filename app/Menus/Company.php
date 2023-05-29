<?php

return [
    [
        'title' => 'Dashboard',
        'icon' => 'house',
        'url' => '/',
    ],
    [
        'title' => 'Estrutura Empresarial',
        'icon' => 'institution',
        'children' => [
            [
                'title' => 'Estrutura de Unidades/Departamental',
                'url' => 'estrutura-departamental',
            ],
            [
                'title' => 'Estrutura de Funções',
                'url' => 'estrutura-funcional',
            ],
            [
                'title' => 'Gestão de Usuários/Colaboradores',
                'url' => 'usuarios',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Escopo',
        'icon' => 'sitemap',
        'children' => [
            [
                'title' => 'Estrutura de Comitês',
                'children' => [
                    [
                        'title' => 'Tipos',
                        'url' => 'comite/tipos',
                    ],
                    [
                        'title' => 'Comitês e Membros',
                        'url' => 'comite/membros',
                    ],
                    [
                        'title' => 'Reuniões',
                        'url' => 'comite/reunioes',
                    ],
                ],
            ],
            [
                'title' => 'Estrututa Normativa/Legal',
                'url' => 'estrutura-normativa-legal',
            ],
            [
                'title' => 'Matriz de Responsabilidades',
                'url' => 'matriz-de-responsabilidades',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Compliance',
        'icon' => 'file-lines',
        'children' => [
            [
                'title' => 'Mapeamento de Processos',
                'url' => 'mapeamento-de-processos',
            ],
            [
                'title' => 'Análise de Riscos nos Processos',
                'url' => 'analise-de-riscos-nos-processos',
            ],
            [
                'title' => 'Gestão de Direitos dos Titulares',
                'url' => 'gestao-de-direitos-dos-titulares',
            ],
            [
                'title' => 'Gestão de Não Conformidades',
                'children' => [
                    [
                        'title' => 'Mapa de Não Conformidades',
                        'url' => 'mapa-de-nao-conformidades',
                    ],
                    [
                        'title' => 'Cadastro de Não Conformidades',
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
                        'title' => 'Gestão de Ameaças',
                        'url' => 'gestao-de-ameacas',
                    ],
                    [
                        'title' => 'Gestão de Incidentes',
                        'url' => 'gestao-de-incidentes',
                    ],
                    [
                        'title' => 'Análise de Riscos',
                        'url' => 'analise-de-riscos',
                    ],
                    [
                        'title' => 'Classificação de Riscos',
                        'url' => 'classificação-de-riscos',
                    ],
                    [
                        'title' => 'Matriz de Riscos',
                        'url' => 'matriz-de-riscos',
                    ],
                ],
            ],
            [
                'title' => 'Plano de Continuidade de Negócios',
                'url' => 'plano-de-continuidade-de-negocios',
            ],
            [
                'title' => 'Gestão de Documentos',
                'url' => 'gestao-de-documentos',
            ],
            [
                'title' => 'Gestão de Auditorias',
                'children' => [
                    [
                        'title' => 'Auditorias Recebidas',
                        'url' => 'auditorias-recebidas',
                    ],
                    [
                        'title' => 'Auditorias de Fornecedores',
                        'url' => 'auditorias-de-fornecedores',
                    ],
                    [
                        'title' => 'Auditorias Internas',
                        'url' => 'auditorias-internas',
                    ],
                    [
                        'title' => 'Auditorias Independentes',
                        'url' => 'auditorias-independentes',
                    ],
                    [
                        'title' => 'Pentestes',
                        'url' => 'pentestes',
                    ],
                ],
            ],
            [
                'title' => 'Controle de Plataformas de Auditorias',
                'url' => 'plataformas-de-auditorias',
            ],
            [
                'title' => 'Programas de Capacitação',
                'url' => 'programas-de-capacitacao',
            ],
        ],
    ],
];
