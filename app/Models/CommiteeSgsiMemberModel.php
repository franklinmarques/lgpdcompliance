<?php

namespace App\Models;

use App\Entities\CommiteeSgsiMember;
use CodeIgniter\Model;

class CommiteeSgsiMemberModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'comite_sgsi_membros';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CommiteeSgsiMember::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_usuario',
        'id_grupo',
        'id_unidade',
        'id_departamento',
        'id_area',
        'id_setor',
        'funcao',
        'data_adesao',
        'data_desligamento',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
//        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
//        'id_grupo' => 'is_natural_no_zero|max_length[11]',
//        'id_unidade' => 'is_natural_no_zero|max_length[11]',
//        'id_departamento' => 'is_natural_no_zero|max_length[11]',
//        'id_area' => 'is_natural_no_zero|max_length[11]',
//        'id_setor' => 'is_natural_no_zero|max_length[11]',
//        'funcao' => 'is_natural_no_zero|max_length[11]',
//        'data_adesao' => 'valid_date',
//        'data_desligamento' => 'valid_date|younger_than_equal_to[data_acesso]',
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
