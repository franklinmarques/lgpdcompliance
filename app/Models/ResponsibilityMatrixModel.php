<?php

namespace App\Models;

use App\Entities\ResponsibilityMatrix;
use CodeIgniter\Model;

class ResponsibilityMatrixModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'matrizes_responsabilidade';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = ResponsibilityMatrix::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'atividade',
        'id_norma',
        'classificacao',
        'id_comite',
        'id_grupo',
        'id_unidade',
        'id_departamento',
        'id_area',
        'id_setor',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'atividade' => 'required|max_length[65535]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
