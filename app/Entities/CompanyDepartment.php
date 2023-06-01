<?php

namespace App\Entities;

use App\Models\CompanyAreaModel;
use App\Models\CompanyUnitModel;

/**
 * @property int $id
 * @property int $id_unidade
 * @property string $nome
 * @property null|string $responsavel_compliance
 * @property null|string $responsavel_seguranca
 * @property CompanyUnit|CompanyUnit[]|null $unit
 * @property CompanyArea[] $areas
 */
class CompanyDepartment extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_unidade' => 'int',
        'nome' => 'string',
        'responsavel_compliance' => '?string',
        'responsavel_seguranca' => '?string',
    ];

    public function getUnit(): object|array|null
    {
        return $this->id_unidade ? (new CompanyUnitModel)->find($this->id_unidade) : null;
    }

    public function getAreas(): array
    {
        return $this->id ? (new CompanyAreaModel)->where('id_departamento', $this->id)->findAll() : [];
    }
}
