<?php

namespace App\Entities;

use App\Models\CommitteeTypeModel;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $id_tipo
 * @property int|null $id_grupo
 * @property int|null $id_unidade
 * @property int|null $id_departamento
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property int|null $funcao
 * @property Time|null $data_adesao
 * @property Time|null $data_desligamento
 */
class CommitteeMember extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_tipo' => 'int',
        'id_grupo' => '?int',
        'id_unidade' => '?int',
        'id_departamento' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'funcao' => '?int',
        'data_adesao' => '?datetime',
        'data_desligamento' => '?datetime',
    ];

    public function getTypeId(): CommitteeType|array|null
    {
        return $this->id_tipo ? (new CommitteeTypeModel)->find($this->id_tipo) : null;
    }
}
