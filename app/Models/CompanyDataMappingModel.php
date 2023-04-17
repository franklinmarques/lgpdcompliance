<?php

namespace App\Models;

use App\Entities\CompanyDataMapping;
use CodeIgniter\Model;

class CompanyDataMappingModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'empresa_data_mapping';
    protected $primaryKey       = 'id_processo';
    protected $useAutoIncrement = false;
    protected $insertID         = 0;
    protected $returnType       = CompanyDataMapping::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_processo',
        'responsavel',
        'dados_pessoais_envolvidos',
        'descricao',
        'tipo_dado',
        'titulares_dados_pessoais',
        'finalidade',
        'base_legal',
        'justificativa_legal',
        'necessario_ripd_dpia',
        'necessario_lia',
        'tipo_fluxo_dado',
        'documentos_envolvidos',
        'sistema_armazenamento',
        'local_tratamento',
        'departamentos_envolvidos',
        'compartilhamento_dados',
        'padroes_protecao',
        'probabilidade_ocorrencia',
        'grau_impacto',
        'resultado_analise_risco',
        'recursos_mitigar_eliminar_risco_acesso',
        'tecnicas_mitigacao',
        'tempo_retencao_dados',
        'justificativa_retencao',
        'tipo_processo',
        'grau_classificacao',
        'papel_empresa',
        'dados_rastreaveis_via_sistema',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'id_processo' => 'required|integer|max_length[11]',
        'responsavel' => 'permit_empty|max_length[65535]',
        'dados_pessoais_envolvidos' => 'permit_empty|max_length[65535]',
        'descricao' => 'permit_empty|max_length[65535]',
//        'tipo_dado' => 'in_list[Pessoal,Sesível,Ambos]',
        'titulares_dados_pessoais' => 'permit_empty|max_length[65535]',
        'finalidade' => 'permit_empty|max_length[65535]',
        'base_legal' => 'permit_empty|max_length[65535]',
        'justificativa_legal' => 'permit_empty|max_length[65535]',
//        'necessario_ripd_dpia' => '',
//        'necessario_lia' => '',
//        'tipo_fluxo_dado' => '',
        'documentos_envolvidos' => 'permit_empty|max_length[65535]',
        'sistema_armazenamento' => 'permit_empty|max_length[65535]',
        'local_tratamento' => 'permit_empty|max_length[65535]',
        'departamentos_envolvidos' => 'permit_empty|max_length[65535]',
//        'compartilhamento_dados' => '',
        'padroes_protecao' => 'permit_empty|max_length[65535]',
//        'probabilidade_ocorrencia' => '',
//        'grau_impacto' => '',
        'resultado_analise_risco' => 'permit_empty|max_length[65535]',
        'recursos_mitigar_eliminar_risco_acesso' => 'permit_empty|max_length[65535]',
//        'tecnicas_mitigacao' => '',
        'tempo_retencao_dados' => 'permit_empty|max_length[65535]',
        'justificativa_retencao' => 'permit_empty|max_length[65535]',
//        'tipo_processo' => '',
        'grau_classificacao' => 'permit_empty|max_length[65535]',
//        'papel_empresa' => '',
//        'dados_rastreaveis_via_sistema' => '',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
