<?php

namespace App\Entities;

use App\Models\CompanyDepartmentModel;
use App\Models\CompanyGroupModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_grupo
 * @property string $nome
 * @property string|null $responsavel
 * @property CompanyGroup|CompanyGroup[]|null $group
 * @property CompanyDepartment[] $departments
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
        return $this->id_grupo ? (new CompanyGroupModel)->find($this->id_grupo) : null;
    }

    public function getDepartments(): array
    {
        return $this->id ? (new CompanyDepartmentModel)->where('id_unidade', $this->id)->findAll() : [];
    }
}
