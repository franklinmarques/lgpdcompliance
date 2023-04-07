<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_usuario
 * @property string|null $arquivo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class TemporaryFile extends Entity
{
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_usuario' => '?int',
        'arquivo' => '?string',
    ];
}
