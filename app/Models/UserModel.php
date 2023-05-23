<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\User;
use JetBrains\PhpStorm\ExpectedValues;

/**
 * @method User|User[]|array|null|object find($id = null);
 * @method User[]|array findAll(int $limit = 0, int $offset = 0)
 * @method User[]|array|null findColumn(string $columnName)
 * @method User|array|null|object first()
 */
class UserModel extends AuthModel implements AuthModelInterface
{
    protected $table = 'usuarios';
    protected $returnType = User::class;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'id_empresa',
        'nome',
        'tipo',
        'url',
        'data_nascimento',
        'sexo',
        'depto',
        'area',
        'setor',
        'cargo',
        'funcao',
        'municipio',
        'local_trabalho',
        'id_grupo',
        'id_unidade',
        'id_depto',
        'id_area',
        'id_setor',
        'id_cargo',
        'id_funcao',
        'foto',
        'foto_descricao',
        'cabecalho',
        'imagem_inicial',
        'tipo_tela_inicial',
        'pagina_inicial',
        'recolher_menu',
        'imagem_fundo',
        'video_fundo',
        'assinatura_digital',
        'tipo_vinculo',
        'rg',
        'cpf',
        'cnpj',
        'pis',
        'razao_social',
        'nome_fantasia',
        'nome_mae',
        'nome_pai',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'id_cidade',
        'id_estado',
        'cep',
        'telefone',
        'telefones',
        'email',
        'senha',
        'nova_senha',
        'token',
        'email_verificado_em',
        'email_anterior',
        'endereco_ip1',
        'endereco_ip2',
        'geolocalizacao_1',
        'geolocalizacao_2',
        'matricula',
        'codigo_pj',
        'contrato',
        'centro_custo',
        'nome_banco',
        'agencia_bancaria',
        'conta_bancaria',
        'tipo_conta_bancaria',
        'operacao_conta_bancaria',
        'pessoa_conta_bancaria',
        'nome_cartao',
        'valor_vt',
        'data_cadastro',
        'data_editado',
        'data_admissao',
        'data_demissao',
        'tipo_demissao',
        'observacoes_demissao',
        'nivel_acesso',
        'hash_acesso',
        'hash_acesso_original',
        'max_colaboradores',
        'observacoes_historico',
        'observacoes_avaliacao_exp',
        'status',
        'ativo',
        'possui_apontamento_horas',
        'faz_somente_apontamento',
        'saldo_apontamentos',
        'flag_ultimo_apontamento',
        'data_hora_ultimo_apontamento',
        'visualizacao_pilula_conhecimento',
        'visualizacao_rodape',
        'banco_horas_icom',
        'banco_horas_icom_2',
    ];

    protected $validationRules = [
        'nome' => 'required|alpha_space|max_length[255]',
        'email' => 'required|valid_email|max_length[255]',
        'senha' => 'permit_empty|max_length[255]',
        'pagina_inicial' => 'permit_empty|max_length[255]',
        'observacoes' => 'permit_empty|max_length[65535]',
        'cpf' => 'permit_empty|valid_cpf',
        'rg' => 'permit_empty|valid_rg',
        'pis' => 'permit_empty|valid_pis',
        'cnpj' => 'permit_empty|valid_cnpj',
    ];

    public function getByCredentials(?string $email = null, ?string $password = null): object|array|null
    {
        return $this->where(['email' => $email, 'senha' => $password])->first();
    }

    public function getBySession(): object|array|null
    {
        return $this->where(['id' => session('id'), 'tipo' => session('tipo')])->first();
    }

    public function getCompany(#[ExpectedValues([User::class])] AuthEntityInterface $authEntity): array|User|null
    {
        if (!is_a($authEntity, User::class)) {
            return null;
        }
        return match ($authEntity->tipo) {
            'administrador', 'empresa' => $authEntity,
            default => $this->find($authEntity->id_empresa),
        };
    }
}
