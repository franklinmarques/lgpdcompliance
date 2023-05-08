<?php

namespace App\Models;

use App\Entities\ResponsibilityMatrixAssignment;
use CodeIgniter\Model;

class ResponsibilityMatrixAssignmentModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'matrizes_responsabilidade_atribuicoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = ResponsibilityMatrixAssignment::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_matriz_responsabilidade',
        'id_usuario',
        'responsavel',
        'aprovador_autoridade',
        'consultado',
        'informado',
        'suporte',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = ['deleteUnusedAssignmet'];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function deleteUnusedAssignmet(array $data)
    {
        if (!$this->checkIfAnAssignments($data['data'])) {
            $this->delete($data['id']);
        }
        return $data;
    }

    private function checkIfAnAssignments(array $data): bool
    {
        if (!empty($data['responsavel'])) {
            return true;
        }
        if (!empty($data['aprovador_autoridade'])) {
            return true;
        }
        if (!empty($data['consultado'])) {
            return true;
        }
        if (!empty($data['informado'])) {
            return true;
        }
        if (!empty($data['suporte'])) {
            return true;
        }
        return false;
    }
}
