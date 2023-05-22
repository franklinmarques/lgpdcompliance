<?php

namespace App\Entities;

use App\Models\CompanyDepartmentModel;
use App\Models\CompanySectorModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_departamento
 * @property string $nome
 * @property string|null $responsavel_compliance
 * @property string|null $responsavel_seguranca
 * @property CompanyDepartment|CompanyDepartment[]|null $department
 * @property CompanySector[] $sectors
 */
class CompanyArea extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_departamento' => 'int',
        'nome' => 'string',
        'responsavel_compliance' => '?string',
        'responsavel_seguranca' => '?string',
    ];

    public function getDepartment(): object|array|null
    {
        return $this->id_departamento ? (new CompanyDepartmentModel)->find($this->id_departamento) : null;
    }

    public function getSectors(): array
    {
        return $this->id ? (new CompanySectorModel)->where('id_area', $this->id)->findAll() : [];
    }
}
