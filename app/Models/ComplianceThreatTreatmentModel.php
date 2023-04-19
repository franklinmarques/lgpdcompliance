<?php

namespace App\Models;

use App\Entities\ComplianceThreatTreatment;
use CodeIgniter\Model;

class ComplianceThreatTreatmentModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'conformidade_tratamento_ameacas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = ComplianceThreatTreatment::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_empresa',
        'acoes',
        'necessita_investimento',
        'valor_solicitado',
        'valor_aprovado',
        'detalhamento_investimentos_necessarios',
        'responsavel_acao',
        'data_prazo_acao',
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
