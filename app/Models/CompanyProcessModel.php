<?php

namespace App\Models;

use App\Entities\CompanyProcess;
use CodeIgniter\Model;

class CompanyProcessModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'empresa_processos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CompanyProcess::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_setor',
        'nome',
        'possui_dados_pessoais',
        'possui_dados_sensiveis',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_setor' => 'required|max_length[11]',
        'nome' => 'required|max_length[255]',
        'possui_dados_pessoais' => 'permit_empty|integer|max_length[1]',
        'possui_dados_sensiveis' => 'permit_empty|integer|max_length[1]',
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
