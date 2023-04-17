<?php

namespace App\Entities;

use App\Models\CompanyUnitModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property CompanyUnit[] $units
 */
class CompanyGroup extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
    ];

    public function getUnits(): array
    {
        return $this->id ? (new CompanyUnitModel)->where('id_grupo', $this->id)->findAll() : [];
    }
}
