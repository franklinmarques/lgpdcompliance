<?php

namespace App\Entities;

/**
 * @property  int $id
 * @property  int $id_empresa
 * @property  string $nome_plataforma
 * @property  string $cliente
 * @property  null|string $link_acesso
 * @property  null|string $usuario_acesso
 * @property  null|string $senha_acesso
 * @property  null|string $observacoes
 */
class AuditPlatform extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome_plataforma' => 'string',
        'cliente' => 'string',
        'link_acesso' => '?string',
        'usuario_acesso' => '?string',
        'senha_acesso' => '?string',
        'observacoes' => '?string',
    ];
}
