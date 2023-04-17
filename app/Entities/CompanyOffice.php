<?php

namespace App\Entities;

use App\Models\CompanyFunctionModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property int|null $familia_cbo
 * @property CompanyFunction[] $functions
 */
class CompanyOffice extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [];

    public function getFunctions(): array
    {
        return $this->id ? (new CompanyFunctionModel)->where('id_cargo', $this->id)->findAll() : [];
    }
}
