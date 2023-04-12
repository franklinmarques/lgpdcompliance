<?php

namespace App\Entities;

use App\Models\CompanyGroupModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_grupo
 * @property string $nome
 * @property string|null $responsavel
 */
class CompanyUnit extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_grupo' => 'int',
        'nome' => 'string',
        'responsavel' => '?string',
    ];

    public function getGroup(): object|array|null
    {
        return (new CompanyGroupModel)->find($this->attributes['id_grupo'] ?? null);
    }
}
