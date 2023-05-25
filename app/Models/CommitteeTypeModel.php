<?php

namespace App\Models;

use App\Entities\CommitteeType;
use CodeIgniter\Model;

/**
 * @method CommitteeType|CommitteeType[]|array|null|object find($id = null);
 * @method CommitteeType[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CommitteeType[]|array|null findColumn(string $columnName)
 * @method CommitteeType|array|null|object first()
 */
class CommitteeTypeModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'comite_tipos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CommitteeType::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['id_empresa', 'nome', 'descricao'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'descricao' => 'permit_empty|max_length[65535]',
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
