<?php

namespace App\Models;

use App\Entities\SystemAccess;
use CodeIgniter\Model;
use JetBrains\PhpStorm\ArrayShape;

class SystemAccessModel extends Model
{
    protected $table = 'acesso_sistema';
    protected $returnType = SystemAccess::class;

    protected $allowedFields = [
        'id_usuario',
        'tipo',
        'data_acesso',
        'data_atualizacao',
        'data_saida',
        'endereco_ip',
        'agente_usuario',
        'id_sessao',
    ];
    protected $createdField = 'data_acesso';
    protected $updatedField = 'data_atualizacao';
    protected $deletedField = 'data_saida';
    protected $beforeDelete = ['destroySession'];

    public function destroySession(#[ArrayShape(['id' => 'int', 'purge' => 'bool'])] array $data = []): array
    {
        return $data;
    }
}
