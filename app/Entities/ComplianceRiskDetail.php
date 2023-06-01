<?php

namespace App\Entities;

/**
 * @property int $id_risco
 * @property string $departamento_responsavel
 * @property int|null $classificacao_prioridade
 * @property null|string $status_risco
 * @property null|string $classificacao_risco
 * @property null|string $origem_identificacao
 * @property null|string $plano_acao
 * @property int|null $plano_acao_automatizado
 * @property null|string $probabilidade_ocorrencia
 * @property null|string $impacto_iminente_risco
 * @property null|string $indice_risco
 */
class ComplianceRiskDetail extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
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
