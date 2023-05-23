<?php

namespace App\Models;

use App\Entities\FederativeUnit;
use CodeIgniter\Model;

/**
 * @method FederativeUnit|FederativeUnit[]|array|null|object find($id = null);
 * @method FederativeUnit[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FederativeUnit[]|array|null findColumn(string $columnName)
 * @method FederativeUnit|array|null|object first()
 */
class FederativeUnitModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'estados';
    protected $primaryKey = 'cod_uf';
    protected $useAutoIncrement = false;
    protected $insertID = 0;
    protected $returnType = FederativeUnit::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'cod_uf',
        'estado',
        'uf',
        'cod_capital',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'cod_uf' => 'required|is_natural|exact_length[2]',
        'estado' => 'required|max_length[30]',
        'uf' => 'required|exact_length[2]',
        'cod_capital' => 'permit_empty|is_natural|max_length[11]',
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
