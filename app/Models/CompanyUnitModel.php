<?php

namespace App\Models;

use App\Entities\CompanyUnit;
use CodeIgniter\Model;

/**
 * @method CompanyUnit|CompanyUnit[]|array|null|object find($id = null);
 * @method CompanyUnit[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompanyUnit[]|array|null findColumn(string $columnName)
 * @method CompanyUnit|array|null|object first()
 */
class CompanyUnitModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'empresa_unidades';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CompanyUnit::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_empresa',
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
        'id_grupo' => 'required|max_length[11]',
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
