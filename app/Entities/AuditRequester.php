<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_empresa
 * @property string $cliente
 * @property Time $data_requisicao
 * @property Time $data_resposta
 * @property string $identificacao_auditoria
 * @property string $nome
 * @property string $telefone
 * @property string $email
 * @property string|null $privacidade_respondente
 * @property string|null $seguranca_respondente
 * @property string|null $outras_areas_respondente
 * @property string|null $ponto_focal
 * @property int|null $resposta_via_plataforma
 * @property string|null $url_plataforma
 * @property string|null $usuario_plataforma
 * @property string|null $senha_plataforma
 * @property string|null $documento_resposta
 * @property Time|null $data_feedback
 * @property string|null $parecer_arquivo
 */
class AuditRequester extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id_empresa' => 'int',
        'cliente' => 'string',
        'data_requisicao' => 'datetime',
        'data_resposta' => 'datetime',
        'identificacao_auditoria' => 'string',
        'nome' => 'string',
        'telefone' => 'string',
        'email' => 'string',
        'privacidade_respondente' => '?string',
        'seguranca_respondente' => '?string',
        'outras_areas_respondente' => '?string',
        'ponto_focal' => '?string',
        'resposta_via_plataforma' => '?int',
        'url_plataforma' => '?string',
        'usuario_plataforma' => '?string',
        'senha_plataforma' => '?string',
        'documento_resposta' => '?string',
        'data_feedback' => '?datetime',
        'parecer_arquivo' => '?string',
    ];
}
