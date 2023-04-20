<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_incidente
 * @property string $descricao_severidade
 * @property string|null $descricao_impactos
 * @property string|null $qualificacao_incidente
 * @property Time|null $data_hora_tratamento
 * @property string|null $descricao_solicitacao
 * @property string|null $plano_acoes_solicitacao
 * @property string|null $acoes_realizadas_para_plano_acoes
 * @property string|null $status_incidente
 */
class ComplianceIncidentDetail extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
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
