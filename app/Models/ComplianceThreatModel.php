<?php

namespace App\Models;

use App\Entities\ComplianceThreat;
use CodeIgniter\Model;

class ComplianceThreatModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'conformidade_ameacas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = ComplianceThreat::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_empresa',
        'nome',
        'tipo',
        'area',
        'grau_severidade',
        'responsavel_ameaca',
        'referencia_gestao_ameacas',
        'gestao_ameacas_aplicada',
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
