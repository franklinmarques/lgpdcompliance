<?php

namespace App\Models;

use App\Entities\AuditPlatform;
use CodeIgniter\Model;

/**
 * @method AuditPlatform|AuditPlatform[]|array|null|object find($id = null);
 * @method AuditPlatform[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AuditPlatform[]|array|null findColumn(string $columnName)
 * @method AuditPlatform|array|null|object first()
 */
class AuditPlatformModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'plataforma_auditorias';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = AuditPlatform::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_empresa',
        'cliente',
        'nome_plataforma',
        'link_acesso',
        'usuario_acesso',
        'senha_acesso',
        'observacoes',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_empresa' => 'required|integer|max_length[11]',
        'nome_plataforma' => 'required|max_length[255]',
        'cliente' => 'required|max_length[255]',
        'link_acesso' => 'permit_empty|valid_url|max_length[255]',
        'usuario_acesso' => 'permit_empty|max_length[255]',
        'senha_acesso' => 'permit_empty|max_length[255]',
        'observacoes' => 'permit_empty|max_length[65535]',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];
}
