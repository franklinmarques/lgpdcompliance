<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id_ameaca
 * @property string $acoes
 * @property int $necessita_investimento
 * @property float|null $valor_solicitado
 * @property float|null $valor_aprovado
 * @property null|string $detalhamento_investimentos_necessarios
 * @property null|string $responsavel_acao
 * @property Time|null $data_prazo_acao
 */
class ComplianceThreatTreatment extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id_ameaca' => 'int',
        'acoes' => 'string',
        'necessita_investimento' => 'int',
        'valor_solicitado' => '?float',
        'valor_aprovado' => '?float',
        'detalhamento_investimentos_necessarios' => '?string',
        'responsavel_acao' => '?string',
        'data_prazo_acao' => '?datetime',
    ];
}
