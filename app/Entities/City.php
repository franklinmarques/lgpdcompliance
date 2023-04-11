<?php

namespace App\Entities;

use App\Models\FederativeUnitModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $cod_mun
 * @property int $cod_uf
 * @property string $municipio
 */
class City extends Entity
{
    protected $datamap = [];
    protected $dates = [];
    protected $casts = [
        'cod_mun' => 'int',
        'cod_uf' => 'int',
        'municipio' => 'string',
    ];

    public function getFederativeUnit(): object|array|null
    {
        return (new FederativeUnitModel)->find($this->attributes['cod_uf'] ?? null);
    }
}
