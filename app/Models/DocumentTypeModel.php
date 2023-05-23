<?php

namespace App\Models;

use App\Entities\DocumentType;
use CodeIgniter\Model;

/**
 * @method DocumentType|DocumentType[]|array|null|object find($id = null);
 * @method DocumentType[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DocumentType[]|array|null findColumn(string $columnName)
 * @method DocumentType|array|null|object first()
 */
class DocumentTypeModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'documento_tipos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = DocumentType::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_empresa',
        'categoria',
        'descricao',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'categoria' => 'required|max_length[11]',
        'descricao' => 'required|max_length[255]',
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
