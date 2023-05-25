<?php

namespace App\Models;

use App\Entities\CompanyStandard;
use CodeIgniter\Model;

/**
 * @method CompanyStandard|CompanyStandard[]|array|null|object find($id = null);
 * @method CompanyStandard[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompanyStandard[]|array|null findColumn(string $columnName)
 * @method CompanyStandard|array|null|object first()
 */
class CompanyStandardModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'empresa_normas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CompanyStandard::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_empresa',
        'nome',
        'descricao',
        'classificacao_obrigatoria',
        'norma_legislativa',
        'id_departamento_responsavel',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_empresa' => 'required|is_natural|max_length[11]',
        'nome' => 'required|max_length[255]',
        'descricao' => 'permit_empty|max_length[65535]',
//        'classificacao_obrigatoria' => 'is_natural|exact_length[1]',
//        'norma_legislativa' => 'is_natural|exact_length[1]',
        'id_departamento_responsavel' => 'permit_empty|is_natural|max_length[11]',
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
