<?php

namespace App\Entities;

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
 * @property null|string $privacidade_respondente
 * @property null|string $seguranca_respondente
 * @property null|string $outras_areas_respondente
 * @property null|string $ponto_focal
 * @property int|null $resposta_via_plataforma
 * @property null|string $url_plataforma
 * @property null|string $usuario_plataforma
 * @property null|string $senha_plataforma
 * @property null|string $documento_resposta
 * @property Time|null $data_feedback
 * @property null|string $parecer_arquivo
 */
class AuditRequester extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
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
