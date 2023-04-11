<?php

namespace App\Entities;

use App\Models\CityModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $cod_uf
 * @property string $estado
 * @property string $uf
 * @property int $cod_capital
 */
class FederativeUnit extends Entity
{
    protected $datamap = [];
    protected $dates = [];
    protected $casts = [
        'cod_uf' => 'int',
        'estado' => 'string',
        'uf' => 'string',
        'cod_capital' => 'int',
    ];

    public function getCapital(): object|array|null
    {
        return (new CityModel)->find($this->attributes['cod_capital'] ?? null);
    }

    public function getCities(): object|array|null
    {
        return (new CityModel)
            ->select('a.*')
            ->from('municipios a')
            ->join('estados b', 'b.cod_uf = a.cod_uf')
            ->join('estados c', 'b.cod_uf = a.cod_uf AND c.cod_capital = a.cod_mun', 'left')
            ->where('a.cod_uf', $this->attributes['cod_uf'] ?? null)
            ->orderBy('c.cod_uf', 'desc')
            ->orderBy('municipio')
            ->groupBy('a.cod_mun')
            ->findAll();
    }
}
