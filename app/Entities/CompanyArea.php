<?php

namespace App\Entities;

use App\Models\CompanyDepartmentModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_departamento
 * @property string $nome
 * @property string|null $responsavel
 */
class CompanyArea extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_departamento' => 'int',
        'nome' => 'string',
        'responsavel' => '?string',
    ];

    public function getDepartment(): object|array|null
    {
        return (new CompanyDepartmentModel)->find($this->attributes['id_departamento'] ?? null);
    }
}
