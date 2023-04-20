<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * @property int $id_risco
 * @property string $departamento_responsavel
 * @property int|null $classificacao_prioridade
 * @property string|null $status_risco
 * @property string|null $classificacao_risco
 * @property string|null $origem_identificacao
 * @property string|null $plano_acao
 * @property int|null $plano_acao_automatizado
 * @property string|null $probabilidade_ocorrencia
 * @property string|null $impacto_iminente_risco
 * @property string|null $indice_risco
 */
class ComplianceRiskDetail extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id_risco' => 'int',
        'departamento_responsavel' => '?string',
        'classificacao_prioridade' => '?int',
        'status_risco' => '?string',
        'classificacao_risco' => '?string',
        'origem_identificacao' => '?string',
        'plano_acao' => '?string',
        'plano_acao_automatizado' => '?int',
        'probabilidade_ocorrencia' => '?string',
        'impacto_iminente_risco' => '?string',
        'indice_risco' => '?string',
    ];
}
