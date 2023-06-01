<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * @property int $id_processo
 * @property null|string $responsavel
 * @property null|string $dados_pessoais_envolvidos
 * @property null|string $descricao
 * @property null|string $tipo_dado
 * @property null|string $titulares_dados_pessoais
 * @property null|string $finalidade
 * @property null|string $base_legal
 * @property null|string $justificativa_legal
 * @property int $necessario_ripd_dpia
 * @property int $necessario_lia
 * @property null|string $tipo_fluxo_dado
 * @property null|string $documentos_envolvidos
 * @property null|string $sistema_armazenamento
 * @property null|string $local_tratamento
 * @property null|string $departamentos_envolvidos
 * @property int $compartilhamento_dados
 * @property null|string $padroes_protecao
 * @property null|string $probabilidade_ocorrencia
 * @property null|string $grau_impacto
 * @property null|string $resultado_analise_risco
 * @property null|string $recursos_mitigar_eliminar_risco_acesso
 * @property null|string $tecnicas_mitigacao
 * @property null|string $tempo_retencao_dados
 * @property null|string $justificativa_retencao
 * @property null|string $tipo_processo
 * @property null|string $grau_classificacao
 * @property null|string $papel_empresa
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
