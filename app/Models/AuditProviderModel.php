<?php

namespace App\Models;

use App\Entities\AuditProvider;
use CodeIgniter\Model;

/**
 * @method AuditProvider|AuditProvider[]|array|null|object find($id = null);
 * @method AuditProvider[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AuditProvider[]|array|null findColumn(string $columnName)
 * @method AuditProvider|array|null|object first()
 */
class AuditProviderModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'auditoria_fornecedores';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = AuditProvider::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_empresa',
        'fornecedor',
        'data_envio',
        'identificacao_auditoria',
        'nome',
        'telefone',
        'email',
        'tipo_fornecedor',
        'tipo_questionario',
        'data_recebimento_resposta',
        'data_feedback',
        'parecer_questionario',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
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
