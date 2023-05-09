<?php

namespace App\Models;

use App\Entities\CommiteeCompliance;
use CodeIgniter\Model;

class CommiteeComplianceModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'comite_compliance';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CommiteeCompliance::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_empresa',
        'titulo',
        'tipo',
        'data_hora',
        'classificacao',
        'pauta',
        'participantes',
        'proximos_passos',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_empresa' => 'required|max_length[11]',
        'titulo' => 'required|max_length[255]',
        'tipo' => 'required',
        'data_hora' => 'required|valid_date',
        'classificacao' => 'permit_empty|max_length[255]',
        'pauta' => 'permit_empty|max_length[65535]',
        'participantes' => 'permit_empty|max_length[65535]',
        'proximos_passos' => 'permit_empty|max_length[65535]',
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
