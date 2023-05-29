<?php

namespace App\Entities;

use App\Enums\DocumentTypeCategoryEnum;
use CodeIgniter\Entity\Entity;

/**
 * @property int $id
 * @property string $nome
 */
class DocumentType extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
    ];
}
