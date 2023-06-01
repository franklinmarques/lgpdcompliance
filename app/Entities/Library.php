<?php

namespace App\Entities;

/**
 * @property int $id
 * @property string $titulo
 * @property int|null $id_tipo
 * @property int|null $id_categoria
 * @property null|string $descricao
 * @property null|string $link
 * @property null|string $disciplina
 * @property null|string $ano_serie
 * @property null|string $tema_curricular
 * @property null|string $uso
 * @property null|string $licenca
 * @property null|string $produzido_por
 * @property null|string $tags
 */
class Library extends AbstractEntity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'titulo' => 'string',
        'id_tipo' => '?int',
        'id_categoria' => '?int',
        'descricao' => '?string',
        'link' => '?string',
        'disciplina' => '?string',
        'ano_serie' => '?string',
        'tema_curricular' => '?string',
        'uso' => '?string',
        'licenca' => '?string',
        'produzido_por' => '?string',
        'tags' => '?json-array',
    ];
}
