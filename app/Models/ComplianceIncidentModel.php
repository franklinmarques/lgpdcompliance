<?php

namespace App\Models;

use App\Entities\ComplianceIncident;
use CodeIgniter\Model;

class ComplianceIncidentModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'conformidade_incidentes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = ComplianceIncident::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_empresa',
        'descricao',
        'ano',
        'data_hora',
        'origem',
        'departamento_responsavel',
        'departamentos_afetados',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'descricao' => 'required|max_length[255]',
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
