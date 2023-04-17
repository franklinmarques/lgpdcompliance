<?php

namespace App\Entities;

use App\Models\CompanyOfficeModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_cargo
 * @property string $nome
 * @property int|null $ocupacao_cbo
 * @property CompanyOffice|CompanyOffice[]|null $office
 */
class CompanyFunction extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [];

    public function getOffice(): object|array|null
    {
        return $this->id_cargo ? (new CompanyOfficeModel)->find($this->id_cargo) : null;
    }
}
