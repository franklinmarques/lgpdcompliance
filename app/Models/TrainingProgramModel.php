<?php

namespace App\Models;

use App\Entities\TrainingProgram;
use CodeIgniter\Model;

/**
 * @method TrainingProgram|TrainingProgram[]|array|null|object find($id = null);
 * @method TrainingProgram[]|array findAll(int $limit = 0, int $offset = 0)
 * @method TrainingProgram[]|array|null findColumn(string $columnName)
 * @method TrainingProgram|array|null|object first()
 */
class TrainingProgramModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'programas_capacitacao';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = TrainingProgram::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_empresa',
        'nome',
        'tipo',
        'data_realizacao',
        'objetivo',
        'id_unidade',
        'id_departamento',
        'id_area',
        'id_setor',
        'arquivo_programa',
        'arquivo_participantes',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'nome' => 'required|max_length[255]',
        'tipo' => 'required',
        'data_realizacao' => 'permit_empty|valid_date',
        'objetivo' => 'max_length[65535]',
        'id_unidade' => 'permit_empty|is_natural|max_length[11]',
        'id_departamento' => 'permit_empty|is_natural|max_length[11]',
        'id_area' => 'permit_empty|is_natural|max_length[11]',
        'id_setor' => 'permit_empty|is_natural|max_length[11]',
        'arquivo_programa' => 'max_length[255]',
        'arquivo_participantes' => 'max_length[255]',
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
