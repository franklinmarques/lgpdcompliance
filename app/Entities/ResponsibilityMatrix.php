<?php

namespace App\Entities;

use App\Enums\ResponsibilityMatrixClassificationEnum;
use CodeIgniter\Entity\Entity;

/**
 * 
 * @property int| $id_empresa
 * @property string $atividade
 * @property int|null $id_norma
 * @property string|null $classificacao
 * @property int|null $id_comite
 * @property int|null $id_grupo
 * @property int|null $id_unidade
 * @property int|null $id_departamento
 * @property int|null $id_area
 * @property int|null $id_setor
 */
class ResponsibilityMatrix extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id_empresa' => 'int',
        'atividade' => 'string',
        'id_norma' => '?int',
        'classificacao' => '?string',
        'id_comite' => '?int',
        'id_grupo' => '?int',
        'id_unidade' => '?int',
        'id_departamento' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
    ];

    public function setClassificacao(?string $value = null): static
    {
        $this->attributes['classificacao'] = ResponsibilityMatrixClassificationEnum::tryFrom($value)?->value;
        return $this;
    }
}
