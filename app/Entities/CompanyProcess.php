<?php

namespace App\Entities;

use App\Models\CompanySectorModel;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_setor
 * @property string $nome
 * @property int $possui_dados_pessoais
 * @property int $possui_dados_sensiveis
 */
class CompanyProcess extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_setor' => 'int',
        'nome' => 'string',
        'possui_dados_pessoais' => 'int',
        'possui_dados_sensiveis' => 'int',
    ];

    public function getSector(): object|array|null
    {
        return (new CompanySectorModel)->find($this->attributes['id_setor'] ?? null);
    }
}
