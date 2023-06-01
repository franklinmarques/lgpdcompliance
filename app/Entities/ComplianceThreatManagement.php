<?php

namespace App\Entities;

use App\Enums\ComplianceThreatRiskResponseEnum;

/**
 * @property int $id_ameaca
 * @property int $id_empresa
 * @property string $fator_ameaca
 * @property null|string $resposta_ameaca
 * @property null|string $controles
 */
class ComplianceThreatManagement extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id_ameaca' => 'int',
        'fator_ameaca' => 'string',
        'resposta_ameaca' => '?string',
        'controles' => '?string',
    ];

    public function setRespostaAmeaca(?string $value = null): static
    {
        $this->attributes['resposta_ameaca'] = ComplianceThreatRiskResponseEnum::tryFrom($value)?->value;
        return $this;
    }
}
