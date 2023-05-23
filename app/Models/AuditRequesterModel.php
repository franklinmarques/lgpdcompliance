<?php

namespace App\Models;

use App\Entities\AuditRequester;
use CodeIgniter\Model;

/**
 * @method AuditRequester|AuditRequester[]|array|null|object find($id = null);
 * @method AuditRequester[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AuditRequester[]|array|null findColumn(string $columnName)
 * @method AuditRequester|array|null|object first()
 */
class AuditRequesterModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'auditoria_requisitantes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = AuditRequester::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_empresa',
        'cliente',
        'data_requisicao',
        'data_resposta',
        'identificacao_auditoria',
        'nome',
        'telefone',
        'email',
        'privacidade_respondente',
        'seguranca_respondente',
        'outras_areas_respondente',
        'ponto_focal',
        'resposta_via_plataforma',
        'url_plataforma',
        'usuario_plataforma',
        'senha_plataforma',
        'documento_resposta',
        'data_feedback',
        'parecer_arquivo',
    ];

    // Dates
    protected $useTimestamps = true;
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
