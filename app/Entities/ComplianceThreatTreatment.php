<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $acoes
 * @property int $necessita_investimento
 * @property float|null $valor_solicitado
 * @property float|null $valor_aprovado
 * @property string|null $detalhamento_investimentos_necessarios
 * @property string|null $responsavel_acao
 * @property Time|null $data_prazo_acao
 */
class ComplianceThreatTreatment extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'acoes' => 'string',
        'necessita_investimento' => 'int',
        'valor_solicitado' => '?float',
        'valor_aprovado' => '?float',
        'detalhamento_investimentos_necessarios' => '?string',
        'responsavel_acao' => '?string',
        'data_prazo_acao' => '?datetime',
    ];
}
