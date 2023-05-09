<?php

return [
    [
        'title' => 'Início',
        'icon' => 'house',
        'url' => '/',
    ],
    [
        'title' => 'Estrutura de Gestão',
        'icon' => 'users',
        'children' => [
            [
                'title' => 'Canais de Comunicação',
                'url' => 'canais-de-comunicacao',
            ],
            [
                'title' => 'Comitê de Compliance',
                'children' => [
                    [
                        'title' => 'Missão',
                        'url' => 'comite-de-compliance/missao',
                    ],
                    [
                        'title' => 'Estrutura',
                        'url' => 'comite-de-compliance/estrutura',
                    ],
                    [
                        'title' => 'Reuniões',
                        'url' => 'comite-de-compliance',
                    ],
                ],
            ],
            [
                'title' => 'Comitê de SGSI',
                'children' => [
                    [
                        'title' => 'Missão',
                        'url' => 'comite-de-sgsi/missao',
                    ],
                    [
                        'title' => 'Estrutura',
                        'url' => 'comite-de-sgsi/estrutura',
                    ],
                    [
                        'title' => 'Reuniões',
                        'url' => 'comite-de-sgsi',
                    ],
                ],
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
            [
                'title' => 'Matriz de Responsabilidades',
                'url' => 'matriz-de-responsabilidades',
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
                        'title' => 'Gestão de Ameaças',
                        'url' => 'gestao-de-ameacas',
                    ],
                    [
                        'title' => 'Gestão de Incidentes',
                        'url' => 'gestao-de-incidentes',
                    ],
                    [
                        'title' => 'Gestão de Riscos',
                        'url' => 'gestao-de-riscos',
                    ],
                    [
                        'title' => 'Classificação de Riscos',
                        'url' => 'classificação-de-riscos',
                    ],
                    [
                        'title' => 'Matriz de Riscos',
                        'url' => 'matriz-de-riscos',
                    ],
                    [
                        'title' => 'Plano de Continuidade',
                        'url' => 'plano-de-continuidade',
                    ],
                    [
                        'title' => 'Gestão de Contratos',
                        'url' => 'gestao-de-contratos',
                    ],
                ],
            ],
            [
                'title' => 'Gestão de Auditorias',
                'children' => [
                    [
                        'title' => 'Auditorias Recebidas',
                        'url' => 'auditorias-recebidas',
                    ],
                    [
                        'title' => 'Auditorias',
                        'url' => 'auditorias',
                    ],
                ],
            ],
            [
                'title' => 'Gestão de Direitos Titulares',
                'url' => 'gestao-de-direitos-titulares',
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
