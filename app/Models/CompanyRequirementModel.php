<?php

namespace App\Models;

use App\Entities\CompanyRequirement;
use CodeIgniter\Model;

/**
 * @method CompanyRequirement|CompanyRequirement[]|array|null|object find($id = null);
 * @method CompanyRequirement[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompanyRequirement[]|array|null findColumn(string $columnName)
 * @method CompanyRequirement|array|null|object first()
 */
class CompanyRequirementModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'empresa_requisitos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CompanyRequirement::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_norma',
        'nome',
        'numero',
        'classificacao_obrigatoria',
        'controle_aplicavel',
        'registro_aplicavel',
        'detalhes',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_norma' => 'required|is_natural|max_length[11]',
        'nome' => 'required|max_length[255]',
        'numero' => 'required|max_length[65535]',
//        'classificacao_obrigatoria' => 'is_natural|exact_length[1]',
//        'controle_aplicavel' => 'is_natural|exact_length[1]',
//        'registro_aplicavel' => 'is_natural|exact_length[1]',
        'detalhes' => 'permit_empty|max_length[65535]',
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
