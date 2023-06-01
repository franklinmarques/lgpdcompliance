<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id_empresa
 * @property string $titulo
 * @property null|string $tipo
 * @property string $nome_responsavel
 * @property Time $data_execucao
 * @property null|string $classificacao
 * @property null|string $documentos_apoio
 * @property null|string $abrangencia_programa
 * @property null|string $programa_realizado
 */
class TrainingProgram extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id_empresa' => 'int',
        'titulo' => 'string',
        'tipo' => '?string',
        'nome_responsavel' => 'string',
        'data_execucao' => 'datetime',
        'classificacao' => '?string',
        'documentos_apoio' => '?string',
        'abrangencia_programa' => '?string',
        'programa_realizado' => '?string',
    ];
}
