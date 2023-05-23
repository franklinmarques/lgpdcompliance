<?php

namespace App\Models;

use App\Entities\CompanyDepartment;
use CodeIgniter\Model;

/**
 * @method CompanyDepartment|CompanyDepartment[]|array|null|object find($id = null);
 * @method CompanyDepartment[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompanyDepartment[]|array|null findColumn(string $columnName)
 * @method CompanyDepartment|array|null|object first()
 */
class CompanyDepartmentModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'empresa_departamentos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CompanyDepartment::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_unidade',
        'nome',
        'responsavel_compliance',
        'responsavel_seguranca',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_unidade' => 'required|max_length[11]',
        'nome' => 'required|max_length[255]',
        'responsavel_compliance' => 'permit_empty|max_length[255]',
        'responsavel_seguranca' => 'permit_empty|max_length[255]',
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
