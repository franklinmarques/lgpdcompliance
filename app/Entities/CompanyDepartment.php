<?php

namespace App\Entities;

use App\Models\CompanyUnitModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_unidade
 * @property string $nome
 * @property string|null $responsavel
 */
class CompanyDepartment extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_unidade' => 'int',
        'nome' => 'string',
        'responsavel' => '?string',
    ];

    public function getUnit(): object|array|null
    {
        return (new CompanyUnitModel)->find($this->attributes['id_unidade'] ?? null);
    }
}
