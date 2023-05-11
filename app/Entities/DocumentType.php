<?php

namespace App\Entities;

use App\Enums\DocumentTypeCategoryEnum;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $categoria
 * @property string $descricao
 */
class DocumentType extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'categoria' => 'string',
        'descricao' => 'string',
    ];

    public function setCategoria(?string $value = null): static
    {
        $this->attributes['categoria'] = DocumentTypeCategoryEnum::tryFrom($value)?->value;
        return $this;
    }
}
