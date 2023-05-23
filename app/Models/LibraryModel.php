<?php

namespace App\Models;

use App\Entities\Library;
use CodeIgniter\Model;

/**
 * @method Library|Library[]|array|null|object find($id = null);
 * @method Library[]|array findAll(int $limit = 0, int $offset = 0)
 * @method Library[]|array|null findColumn(string $columnName)
 * @method Library|array|null|object first()
 */
class LibraryModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'biblioteca';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = Library::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'titulo',
        'id_tipo',
        'id_categoria',
        'descricao',
        'link',
        'disciplina',
        'ano_serie',
        'tema_curricular',
        'uso',
        'licenca',
        'produzido_por',
        'tags',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'titulo' => 'required|max_length[255]',
        'id_tipo' => 'permit_empty|is_natural_no_zero|max_length[11]',
        'id_categoria' => 'permit_empty|is_natural_no_zero|max_length[11]',
        'descricao' => 'max_length[4294967295]',
        'link' => 'permit_empty|valid_url_strict|max_length[255]',
        'disciplina' => 'max_length[255]',
        'ano_serie' => 'max_length[255]',
        'tema_curricular' => 'max_length[255]',
        'uso' => 'max_length[255]',
        'licenca' => 'max_length[255]',
        'produzido_por' => 'max_length[255]',
        'tags' => 'permit_empty|valid_json|max_length[4294967295]',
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
