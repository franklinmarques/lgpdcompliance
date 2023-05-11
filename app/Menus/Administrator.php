<?php

return [
    [
        'title' => 'Início',
        'icon' => 'house',
        'url' => '/',
    ],
    [
        'title' => 'Lista de Pendências',
        'icon' => 'calendar',
        'url' => 'lista-de-pendencias',
    ],
    [
        'title' => 'Biblioteca',
        'icon' => 'book',
        'url' => 'biblioteca',
    ],
    [
        'title' => 'Empresas',
        'icon' => 'institution',
        'url' => 'empresas',
    ],
    [
        'title' => 'Programas de Capacitação',
        'icon' => 'graduation-cap',
        'children' => [
            [
                'title' => 'Treinamentos',
                'url' => 'programas-de-capacitacao/treinamentos',
            ],
            [
                'title' => 'Alocação de treinamentos',
                'url' => 'programas-de-capacitacao/alocacao-de-treinamentos',
            ],
        ],
    ],
    [
        'title' => 'Tipos de Documentos',
        'icon' => 'folder',
        'url' => 'tipos-de-documentos',
    ],
    [
        'title' => 'Gestão da Plataforma',
        'icon' => 'server',
        'children' => [
            [
                'title' => 'Gestão de Processos',
                'url' => 'gestao-da-plataforma/processos',
            ],
            [
                'title' => 'Backup/restore de database',
                'url' => 'gestao-da-plataforma/backups',
            ],
            [
                'title' => 'Log de usuários',
                'url' => 'gestao-da-plataforma/logs',
            ],
            [
                'title' => 'Páginas visitadas',
                'url' => 'gestao-da-plataforma/historico',
            ],
        ],
    ],
];
