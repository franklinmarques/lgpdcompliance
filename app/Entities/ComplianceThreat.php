<?php

namespace App\Entities;

use App\Enums\ComplianceThreatSeverityEnum;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property null|string $tipo
 * @property null|string $area
 * @property int|null $grau_severidade
 * @property null|string $responsavel_ameaca
 * @property null|string $referencia_gestao_ameacas
 * @property int|null $gestao_ameacas_aplicada
 */
class ComplianceThreat extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => '?string',
        'tipo' => '?string',
        'area' => '?string',
        'grau_severidade' => '?int',
        'responsavel_ameaca' => '?string',
        'referencia_gestao_ameacas' => '?string',
        'gestao_ameacas_aplicada' => '?int',
    ];

    public function setGrauSeveridade(?int $value = null): static
    {
        $this->attributes['grau_severidade'] = ComplianceThreatSeverityEnum::tryFrom($value)?->value;
        return $this;
    }
}
