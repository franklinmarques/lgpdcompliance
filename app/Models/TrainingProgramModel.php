<?php

namespace App\Models;

use App\Entities\TrainingProgram;
use CodeIgniter\Model;

class TrainingProgramModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'programas_capacitacao';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = TrainingProgram::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'titulo',
        'tipo',
        'nome_responsavel',
        'data_execucao',
        'classificacao',
        'documentos_apoio',
        'abrangencia_programa',
        'programa_realizado',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'titulo' => 'required|max_length[255]',
        'tipo' => 'required',
        'nome_responsavel' => 'required|max_length[255]',
        'data_execucao' => 'required|valid_date',
        'documentos_apoio' => 'max_length[65535]',
        'abrangencia_programa' => 'max_length[65535]',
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
