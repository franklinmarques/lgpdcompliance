<?php

namespace App\Models;

use App\Entities\CompanyFunction;
use CodeIgniter\Model;

/**
 * @method CompanyFunction|CompanyFunction[]|array|null|object find($id = null);
 * @method CompanyFunction[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompanyFunction[]|array|null findColumn(string $columnName)
 * @method CompanyFunction|array|null|object first()
 */
class CompanyFunctionModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'empresa_funcoes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CompanyFunction::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id', 'id_cargo', 'nome', 'ocupacao_cbo'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_cargo' => 'required|max_length[11]',
        'nome' => 'required|max_length[255]',
        'ocupacao_cbo' => 'permit_empty|is_natural|max_length[2]',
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
