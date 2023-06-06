<?php

namespace App\Entities;

use App\Models\CommitteeModel;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_comite
 * @property int $id_usuario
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
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_comite' => 'int',
        'id_usuario' => 'int',
        'id_grupo' => '?int',
        'id_unidade' => '?int',
        'id_departamento' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'funcao' => '?int',
        'data_adesao' => '?datetime',
        'data_desligamento' => '?datetime',
    ];

    public function getCommittee(): Committee|array|null
    {
        return $this->id_comite ? (new CommitteeModel)->find($this->id_comite) : null;
    }
}
