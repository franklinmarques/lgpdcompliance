<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id_empresa
 * @property string $nome
 * @property string $tipo
 * @property Time|null $data_realizacao
 * @property null|string $objetivo
 * @property int|null $id_unidade
 * @property int|null $id_departamento
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property null|string $arquivo_programa
 * @property null|string $arquivo_participantes
 */
class TrainingProgram extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
        'data_realizacao' => '?datetime',
        'objetivo' => '?string',
        'id_unidade' => '?int',
        'id_departamento' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'arquivo_programa' => '?string',
        'arquivo_participantes' => '?string',
    ];
}
