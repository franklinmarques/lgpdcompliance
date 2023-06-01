<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id_incidente
 * @property string $descricao_severidade
 * @property null|string $descricao_impactos
 * @property null|string $qualificacao_incidente
 * @property Time|null $data_hora_tratamento
 * @property null|string $descricao_solicitacao
 * @property null|string $plano_acoes_solicitacao
 * @property null|string $acoes_realizadas_para_plano_acoes
 * @property null|string $status_incidente
 */
class ComplianceIncidentDetail extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id_incidente' => 'int',
        'descricao_severidade' => '?string',
        'descricao_impactos' => '?string',
        'qualificacao_incidente' => '?string',
        'data_hora_tratamento' => '?datetime',
        'descricao_solicitacao' => '?string',
        'plano_acoes_solicitacao' => '?string',
        'acoes_realizadas_para_plano_acoes' => '?string',
        'status_incidente' => '?string',
    ];
}
