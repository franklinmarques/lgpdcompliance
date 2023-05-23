<?php

namespace App\Models;

use App\Entities\LibraryType;
use CodeIgniter\Model;

/**
 * @method LibraryType|LibraryType[]|array|null|object find($id = null);
 * @method LibraryType[]|array findAll(int $limit = 0, int $offset = 0)
 * @method LibraryType[]|array|null findColumn(string $columnName)
 * @method LibraryType|array|null|object first()
 */
class LibraryTypeModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'biblioteca_tipos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = LibraryType::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'nome',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'nome' => 'required|is_unique|max_length[255]'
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
