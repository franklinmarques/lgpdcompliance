<?php

namespace App\Entities;

use App\Models\CompanyStandardModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_norma
 * @property string $nome
 * @property string $numero
 * @property int $classificacao_obrigatoria
 * @property int $controle_aplicavel
 * @property int $registro_aplicavel
 * @property null|string $detalhes
 */
class CompanyRequirement extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_norma' => 'int',
        'nome' => 'string',
        'numero' => 'string',
        'classificacao_obrigatoria' => 'int',
        'controle_aplicavel' => 'int',
        'registro_aplicavel' => 'int',
        'detalhes' => '?string',
    ];

    public function getStandard(): object|array|null
    {
        return $this->id_norma ? (new CompanyStandardModel)->find($this->id_norma) : null;
    }
}
