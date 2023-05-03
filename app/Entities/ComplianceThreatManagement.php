<?php

namespace App\Entities;

use App\Enums\ComplianceThreatRiskResponseEnum;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id_ameaca
 * @property int $id_empresa
 * @property string $fator_ameaca
 * @property string|null $resposta_ameaca
 * @property string|null $controles
 */
class ComplianceThreatManagement extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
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
