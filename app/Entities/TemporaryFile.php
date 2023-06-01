<?php

namespace App\Entities;

/**
 * @property int $id
 * @property int|null $id_usuario
 * @property null|string $arquivo
 */
class TemporaryFile extends AbstractEntity
{
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_usuario' => '?int',
        'arquivo' => '?string',
    ];
}
