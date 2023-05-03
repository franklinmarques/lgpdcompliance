<?php

namespace App\Models;

use App\Entities\ComplianceThreatManagement;
use CodeIgniter\Model;

class ComplianceThreatManagementModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'conformidade_ameaca_gestoes';
    protected $primaryKey = 'id_ameaca';
    protected $useAutoIncrement = false;
    protected $insertID = 0;
    protected $returnType = ComplianceThreatManagement::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_ameaca',
        'fator_ameaca',
        'resposta_ameaca',
        'controles',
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
