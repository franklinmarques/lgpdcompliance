<?php

namespace App\Models;

use App\Entities\ComplianceRightHolder;
use CodeIgniter\Model;

class ComplianceRightHolderModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'conformidade_direitos_titulares';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = ComplianceRightHolder::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_empresa',
        'origem',
        'data_hora',
        'id_tipo',
        'severidade',
        'impacto',
        'ocorreu_vazamento_dados',
        'titular_dados',
        'validacao_autenticidade',
        'data_hora_tratamento',
        'descricao_solicitacao',
        'plano_acoes_solicitacao',
        'plano_acoes_realizacoes',
        'status_solicitacao',
    ];

    // Dates
    protected $useTimestamps = false;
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
