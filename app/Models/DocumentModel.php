<?php

namespace App\Models;

use App\Entities\Document;
use CodeIgniter\Model;

/**
 * @method Document|Document[]|array|null|object find($id = null);
 * @method Document[]|array findAll(int $limit = 0, int $offset = 0)
 * @method Document|array|null|object first()
 */
class DocumentModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'documentos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = Document::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'nome',
        'id_empresa',
        'id_tipo',
        'status',
        'versao',
        'data_publicacao',
        'id_comite',
        'id_departamento',
        'id_area',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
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
