<?php

namespace App\Entities;

use App\Models\CompanyAreaModel;
use App\Models\CompanyUnitModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_unidade
 * @property string $nome
 * @property string|null $responsavel
 * @property CompanyUnit|CompanyUnit[]|null $unit
 * @property CompanyArea[] $areas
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
        return (new CompanyUnitModel)->find($this->id_unidade);
    }

    public function getAreas(): array
    {
        return (new CompanyAreaModel)->where('id_departamento', $this->id)->findAll();
    }
}
