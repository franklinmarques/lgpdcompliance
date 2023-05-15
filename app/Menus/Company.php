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
                'title' => 'Comitê de Compliance/SGSI',
                'children' => [
                    [
                        'title' => 'Missão',
                        'url' => 'comite/missao',
                    ],
                    [
                        'title' => 'Membros',
                        'url' => 'comite/membros',
                    ],
                    [
                        'title' => 'Reuniões',
                        'url' => 'comite/reunioes',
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
                ],
            ],
            [
                'title' => 'Plns. Continuidade de Negócios',
                'url' => 'plano-de-continuidade-de-negocios',
            ],
            [
                'title' => 'Gestão de Contratos',
                'url' => 'gestao-de-contratos',
            ],
            [
                'title' => 'Gestão de Auditorias',
                'children' => [
                    [
                        'title' => 'Auditorias Recebidas',
                        'url' => 'auditorias-recebidas',
                    ],
                    [
                        'title' => 'Auditorias de Terceiros',
                        'url' => 'auditorias-de-terceiros',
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
