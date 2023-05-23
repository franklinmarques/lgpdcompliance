<?php

namespace App\Models;

use App\Entities\CompanyOffice;
use CodeIgniter\Model;

/**
 * @method CompanyOffice|CompanyOffice[]|array|null|object find($id = null);
 * @method CompanyOffice[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompanyOffice[]|array|null findColumn(string $columnName)
 * @method CompanyOffice|array|null|object first()
 */
class CompanyOfficeModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'empresa_cargos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CompanyOffice::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id', 'id_empresa', 'nome', 'familia_cbo'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_empresa' => 'required|max_length[11]',
        'nome' => 'required|max_length[255]',
        'familia_cbo' => 'permit_empty|is_natural|max_length[6]',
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
