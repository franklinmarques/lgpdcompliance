<?php

namespace App\Entities;

use App\Models\CompanyFunctionModel;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property int|null $familia_cbo
 * @property CompanyFunction[] $functions
 */
class CompanyOffice extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'familia_cbo' => '?int',
    ];

    public function getFunctions(): array
    {
        return $this->id ? (new CompanyFunctionModel)->where('id_cargo', $this->id)->findAll() : [];
    }
}
