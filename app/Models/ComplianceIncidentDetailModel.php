<?php

namespace App\Models;

use App\Entities\ComplianceIncidentDetail;
use CodeIgniter\Model;

class ComplianceIncidentDetailModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'conformidade_incidente_detalhes';
    protected $primaryKey = 'id_incidente';
    protected $useAutoIncrement = false;
    protected $insertID = 0;
    protected $returnType = ComplianceIncidentDetail::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_incidente',
        'descricao_severidade',
        'descricao_impactos',
        'qualificacao_incidente',
        'data_hora_tratamento',
        'descricao_solicitacao',
        'plano_acoes_solicitacao',
        'acoes_realizadas_para_plano_acoes',
        'status_incidente',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'descricao_severidade' => 'required|max_length[255]',
        'descricao_impactos' => 'required|max_length[255]',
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
