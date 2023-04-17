<?php

namespace App\Entities;

use App\Models\CompanyAreaModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_area
 * @property string $nome
 * @property string|null $cnpj
 * @property CompanyArea|CompanyArea[]|null $area
 */
class CompanySector extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_area' => 'int',
        'nome' => 'string',
        'cnpj' => '?string',
        'responsavel' => '?string',
    ];

    public function getArea(): object|array|null
    {
        return $this->id_area ? (new CompanyAreaModel)->find($this->id_area) : null;
    }
}
