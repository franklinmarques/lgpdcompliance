<?php

namespace App\Entities;

use App\Enums\ComplianceThreatSeverityEnum;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string|null $tipo
 * @property string|null $area
 * @property int|null $grau_severidade
 * @property string|null $responsavel_risco
 * @property string|null $referencia_gestao_riscos
 * @property int|null $gestao_riscos_aplicada
 */
class ComplianceThreat extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => '?string',
        'tipo' => '?string',
        'area' => '?string',
        'grau_severidade' => '?int',
        'responsavel_risco' => '?string',
        'referencia_gestao_riscos' => '?string',
        'gestao_riscos_aplicada' => '?int',
    ];

    public function setGrauSeveridade(?int $value = null): static
    {
        $this->attributes['grau_severidade'] = ComplianceThreatSeverityEnum::tryFrom($value)->value ?? null;
        return $this;
    }
}
