<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id_empresa
 * @property string $fornecedor
 * @property Time $data_envio
 * @property string $identificacao_auditoria
 * @property string $nome
 * @property string $telefone
 * @property string $email
 * @property null|string $tipo_fornecedor
 * @property null|string $tipo_questionario
 * @property Time|null $data_recebimento_resposta
 * @property Time|null $data_feedback
 * @property null|string $parecer_questionario
 */
class AuditProvider extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id_empresa' => 'int',
        'fornecedor' => 'string',
        'data_envio' => 'datetime',
        'identificacao_auditoria' => 'string',
        'nome' => 'string',
        'telefone' => 'string',
        'email' => 'string',
        'tipo_fornecedor' => '?string',
        'tipo_questionario' => '?string',
        'data_recebimento_resposta' => '?datetime',
        'data_feedback' => '?datetime',
        'parecer_questionario' => '?string',
    ];
}
