<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property null|string $origem
 * @property Time|null $data_hora
 * @property int|null $id_tipo
 * @property null|string $severidade
 * @property null|string $impacto
 * @property int|null $ocorreu_vazamento_dados
 * @property null|string $titular_dados
 * @property null|string $validacao_autenticidade
 * @property Time|null $data_hora_tratamento
 * @property null|string $descricao_solicitacao
 * @property null|string $plano_acoes_solicitacao
 * @property null|string $plano_acoes_realizacoes
 * @property int|null $status_solicitacao
 */
class ComplianceRightHolder extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'origem' => 'string',
        'data_hora' => '?datetime',
        'id_tipo' => '?int',
        'severidade' => '?string',
        'impacto' => '?string',
        'ocorreu_vazamento_dados' => '?int',
        'titular_dados' => '?string',
        'validacao_autenticidade' => '?string',
        'data_hora_tratamento' => '?datetime',
        'descricao_solicitacao' => '?string',
        'plano_acoes_solicitacao' => '?string',
        'plano_acoes_realizacoes' => '?string',
        'status_solicitacao' => '?int',
    ];
}
