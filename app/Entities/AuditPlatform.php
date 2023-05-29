<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * @property  int $id
 * @property  int $id_empresa
 * @property  string $nome_plataforma
 * @property  string $cliente
 * @property  string|null $link_acesso
 * @property  string|null $usuario_acesso
 * @property  string|null $senha_acesso
 * @property  string|null $observacoes
 */
class AuditPlatform extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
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
