<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_empresa
 * @property string $fornecedor
 * @property Time $data_envio
 * @property string $identificacao_auditoria
 * @property string $nome
 * @property string $telefone
 * @property string $email
 * @property string|null $tipo_fornecedor
 * @property string|null $tipo_questionario
 * @property Time|null $data_recebimento_resposta
 * @property Time|null $data_feedback
 * @property string|null $parecer_questionario
 */
class AuditProvider extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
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
