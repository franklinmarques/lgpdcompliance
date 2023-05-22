<?php

namespace App\Entities;

use App\Models\CompanyDepartmentModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string|null $responsavel_compliance
 * @property string|null $responsavel_seguranca
 * @property CompanyDepartment[] $departments
 */
class CompanyUnit extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'responsavel_compliance' => '?string',
        'responsavel_seguranca' => '?string',
    ];

    public function getDepartments(): array
    {
        return $this->id ? (new CompanyDepartmentModel)->where('id_unidade', $this->id)->findAll() : [];
    }
}
