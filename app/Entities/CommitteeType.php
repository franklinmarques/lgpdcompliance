<?php

namespace App\Entities;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property null|string $descricao
 */
class CommitteeType extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
    ];
}
