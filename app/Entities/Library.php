<?php

namespace App\Entities;

/**
 * @property int $id
 * @property string $titulo
 * @property int|null $id_tipo
 * @property int|null $id_categoria
 * @property string|null $descricao
 * @property string|null $link
 * @property string|null $disciplina
 * @property string|null $ano_serie
 * @property string|null $tema_curricular
 * @property string|null $uso
 * @property string|null $licenca
 * @property string|null $produzido_por
 * @property string|null $tags
 */
class Library extends AbstractEntity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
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
