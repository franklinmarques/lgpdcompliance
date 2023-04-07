<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string|null $descricao
 * @property int $classificacao_obrigatoria
 * @property int $norma_legislativa
 * @property int|null $id_departamento_responsavel
 */
class CompanyStandard extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'classificacao_obrigatoria' => 'int',
        'norma_legislativa' => 'int',
        'id_departamento_responsavel' => '?int',
    ];
}
