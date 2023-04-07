<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * @property int $id_processo
 * @property string|null $responsavel
 * @property string|null $dados_pessoais_envolvidos
 * @property string|null $descricao
 * @property string|null $tipo_dado
 * @property string|null $titulares_dados_pessoais
 * @property string|null $finalidade
 * @property string|null $base_legal
 * @property string|null $justificativa_legal
 * @property int $necessario_ripd_dpia
 * @property int $necessario_lia
 * @property string|null $tipo_fluxo_dado
 * @property string|null $documentos_envolvidos
 * @property string|null $sistema_armazenamento
 * @property string|null $local_tratamento
 * @property string|null $departamentos_envolvidos
 * @property int $compartilhamento_dados
 * @property string|null $padroes_protecao
 * @property string|null $probabilidade_ocorrencia
 * @property string|null $grau_impacto
 * @property string|null $resultado_analise_risco
 * @property string|null $recursos_mitigar_eliminar_risco_acesso
 * @property string|null $tecnicas_mitigacao
 * @property string|null $tempo_retencao_dados
 * @property string|null $justificativa_retencao
 * @property string|null $tipo_processo
 * @property string|null $grau_classificacao
 * @property string|null $papel_empresa
 * @property int $dados_rastreaveis_via_sistema
 */
class CompanyDataMapping extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id_processo' => 'int',
        'responsavel' => '?string',
        'dados_pessoais_envolvidos' => '?string',
        'descricao' => '?string',
        'tipo_dado' => '?string',
        'titulares_dados_pessoais' => '?string',
        'finalidade' => '?string',
        'base_legal' => '?string',
        'justificativa_legal' => '?string',
        'necessario_ripd_dpia' => 'int',
        'necessario_lia' => 'int',
        'tipo_fluxo_dado' => '?string',
        'documentos_envolvidos' => '?string',
        'sistema_armazenamento' => '?string',
        'local_tratamento' => '?string',
        'departamentos_envolvidos' => '?string',
        'compartilhamento_dados' => 'int',
        'padroes_protecao' => '?string',
        'probabilidade_ocorrencia' => '?string',
        'grau_impacto' => '?string',
        'resultado_analise_risco' => '?string',
        'recursos_mitigar_eliminar_risco_acesso' => '?string',
        'tecnicas_mitigacao' => '?string',
        'tempo_retencao_dados' => '?string',
        'justificativa_retencao' => '?string',
        'tipo_processo' => '?string',
        'grau_classificacao' => '?string',
        'papel_empresa' => '?string',
        'dados_rastreaveis_via_sistema' => 'int',
    ];
}
