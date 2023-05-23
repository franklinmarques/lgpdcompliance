<?php

namespace App\Models;

use App\Entities\CompanyArea;
use CodeIgniter\Model;

/**
 * @method CompanyArea|CompanyArea[]|array|null|object find($id = null);
 * @method CompanyArea[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompanyArea[]|array|null findColumn(string $columnName)
 * @method CompanyArea|array|null|object first()
 */
class CompanyAreaModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'empresa_areas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CompanyArea::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_departamento',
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
        'id_departamento' => 'required|max_length[11]',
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
