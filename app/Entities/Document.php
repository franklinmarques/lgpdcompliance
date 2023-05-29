<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property int|null $id_tipo
 * @property int|null $status
 * @property null|string $versao
 * @property Time|null $data_publicacao
 * @property null|int $id_comite
 * @property null|int $id_unidade
 * @property null|int $id_departamento
 * @property null|int $id_area
 */
class Document extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'id_tipo' => 'int',
        'status' => 'int',
        'versao' => '?string',
        'data_publicacao' => '?datetime',
        'id_comite' => '?int',
        'id_unidade' => '?int',
        'id_departamento' => '?int',
        'id_area' => '?int',
    ];
}
