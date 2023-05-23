<?php

namespace App\Models;

use App\Entities\CommitteeMeeting;
use CodeIgniter\Model;

/**
 * @method CommitteeMeeting|CommitteeMeeting[]|array|null|object find($id = null);
 * @method CommitteeMeeting[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CommitteeMeeting[]|array|null findColumn(string $columnName)
 * @method CommitteeMeeting|array|null|object first()
 */
class CommitteeMeetingModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'comite_reunioes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CommitteeMeeting::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'id_empresa',
        'titulo',
        'tipo_comite',
        'data_hora',
        'tipo_reuniao',
        'ata',
        'participantes',
        'proximos_passos',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_empresa' => 'required|max_length[11]',
        'titulo' => 'required|max_length[255]',
        'tipo_comite' => 'required',
        'data_hora' => 'required|valid_date',
        'tipo_reuniao' => 'permit_empty|max_length[255]',
        'ata' => 'permit_empty|max_length[65535]',
        'participantes' => 'permit_empty|max_length[65535]',
        'proximos_passos' => 'permit_empty|max_length[65535]',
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
