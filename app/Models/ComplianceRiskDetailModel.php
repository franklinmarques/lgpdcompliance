<?php

namespace App\Models;

use App\Entities\ComplianceRiskDetail;
use CodeIgniter\Model;

class ComplianceRiskDetailModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'conformidade_risco_detalhes';
    protected $primaryKey = 'id_risco';
    protected $useAutoIncrement = false;
    protected $insertID = 0;
    protected $returnType = ComplianceRiskDetail::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_risco',
        'departamento_responsavel',
        'classificacao_prioridade',
        'status_risco',
        'classificacao_risco',
        'origem_identificacao',
        'plano_acao',
        'plano_acao_automatizado',
        'probabilidade_ocorrencia',
        'impacto_iminente_risco',
        'indice_risco',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'departamento_responsavel' => 'required|max_length[255]',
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
