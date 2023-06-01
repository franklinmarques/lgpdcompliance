<?php

namespace App\Entities;

use App\Models\CompanyDepartmentModel;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property null|string $responsavel_compliance
 * @property null|string $responsavel_seguranca
 * @property CompanyDepartment[] $departments
 */
class CompanyUnit extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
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
