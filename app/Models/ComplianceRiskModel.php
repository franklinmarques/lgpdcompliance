<?php

namespace App\Models;

use App\Entities\ComplianceRisk;
use CodeIgniter\Model;

class ComplianceRiskModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'conformidade_riscos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = ComplianceRisk::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_empresa',
        'titulo',
        'ano',
        'data_hora',
        'identidade_risco',
        'identidade_ameaca',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'titulo' => 'required|max_length[255]',
        'ano' => 'valid_year',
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
