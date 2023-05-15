<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_empresa
 * @property string $titulo
 * @property string|null $tipo
 * @property string $nome_responsavel
 * @property Time $data_execucao
 * @property string|null $classificacao
 * @property string|null $documentos_apoio
 * @property string|null $abrangencia_programa
 * @property string|null $programa_realizado
 */
class TrainingProgram extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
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
