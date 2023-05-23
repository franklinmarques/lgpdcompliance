<?php

namespace App\Models;

use App\Entities\CommitteeMember;
use CodeIgniter\Model;

/**
 * @method CommitteeMember|CommitteeMember[]|array|null|object find($id = null);
 * @method CommitteeMember[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CommitteeMember[]|array|null findColumn(string $columnName)
 * @method CommitteeMember|array|null|object first()
 */
class CommitteeMemberModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'comite_membros';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CommitteeMember::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_usuario',
        'tipo_comite',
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
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'tipo_comite' => 'required',
        'id_grupo' => 'permit_empty|is_natural_no_zero|max_length[11]',
        'id_unidade' => 'permit_empty|is_natural_no_zero|max_length[11]',
        'id_departamento' => 'permit_empty|is_natural_no_zero|max_length[11]',
        'id_area' => 'permit_empty|is_natural_no_zero|max_length[11]',
        'id_setor' => 'permit_empty|is_natural_no_zero|max_length[11]',
        'funcao' => 'permit_empty|is_natural_no_zero|max_length[1]',
        'data_adesao' => 'permit_empty|valid_date|prior_than_equal_to[data_desligamento]',
        'data_desligamento' => 'permit_empty|valid_date|later_than_equal_to[data_adesao]',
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
