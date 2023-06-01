<?php

namespace App\Entities;

use App\Models\CompanyOfficeModel;

/**
 * @property int $id
 * @property int $id_cargo
 * @property string $nome
 * @property int|null $ocupacao_cbo
 * @property CompanyOffice|CompanyOffice[]|null $office
 */
class CompanyFunction extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_cargo' => 'int',
        'nome' => 'string',
        'ocupacao_cbo' => '?int',
    ];

    public function getOffice(): object|array|null
    {
        return $this->id_cargo ? (new CompanyOfficeModel)->find($this->id_cargo) : null;
    }
}
