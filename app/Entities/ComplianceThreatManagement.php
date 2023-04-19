<?php

namespace App\Entities;

use App\Enums\ComplianceThreatRiskResponseEnum;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $fator_risco
 * @property string|null $resposta_risco
 * @property string|null $controles
 */
class ComplianceThreatManagement extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'fator_risco' => 'string',
        'resposta_risco' => '?string',
        'controles' => '?string',
    ];

    public function setRespostaRisco(?string $value = null): static
    {
        $this->attributes['resposta_risco'] = ComplianceThreatRiskResponseEnum::tryFrom($value)->value ?? null;
        return $this;
    }
}
