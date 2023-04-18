<?php

namespace App\Entities;

use App\Enums\UserAccessLevelEnum;
use App\Enums\GenderEnum;
use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Enums\UserBankAccountTypeEnum;
use App\Enums\UserDismissalTypeEnum;
use App\Enums\UserPersonKindEnum;
use App\Enums\UserSplashScreenTypeEnum;
use App\Enums\UserBondTypeEnum;
use App\Libraries\Auth;
use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_empresa
 * @property string $nome
 * @property string $tipo
 * @property string $url
 * @property Time|null $data_nascimento
 * @property string|null $sexo
 * @property string|null $depto
 * @property string|null $area
 * @property string|null $setor
 * @property string|null $cargo
 * @property string|null $funcao
 * @property string|null $municipio
 * @property string|null $loacl_trabalho
 * @property int|null $id_grupo
 * @property int|null $id_unidade
 * @property int|null $id_depto
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property int|null $id_cargo
 * @property int|null $id_funcao
 * @property string $foto
 * @property string|null $foto_descricao
 * @property string|null $cabecalho
 * @property string $imagem_inicial
 * @property int $tipo_tela_inicial
 * @property string|null $pagina_inicial
 * @property bool|null $recolher_menu
 * @property string|null $imagem_fundo
 * @property string|null $video_fundo
 * @property string|null $assinatura_digital
 * @property int|null $tipo_vinculo
 * @property string|null $rg
 * @property string|null $cpf
 * @property string|null $cnpj
 * @property string|null $pis
 * @property string|null $razao_social
 * @property string|null $nome_fantasia
 * @property string|null $nome_mae
 * @property string|null $nome_pai
 * @property string|null $endereco
 * @property int|null $numero
 * @property string|null $complemento
 * @property string|null $bairro
 * @property int|null $id_cidade
 * @property int|null $id_estado
 * @property string|null $cep
 * @property string|null $telefone
 * @property array|null $telefones
 * @property string $email
 * @property string $senha
 * @property string|null $nova_senha
 * @property string $token
 * @property Time|null $email_verificado_em
 * @property string|null $email_anterior
 * @property string|null $endereco_ip1
 * @property string|null $endereco_ip2
 * @property string|null $geolocalizacao_1
 * @property string|null $geolocalizacao_2
 * @property string|null $matricula
 * @property string|null $codigo_pj
 * @property string|null $contrato
 * @property string|null $centro_custo
 * @property string|null $nome_banco
 * @property string|null $agencia_bancaria
 * @property string|null $conta_bancaria
 * @property string|null $tipo_conta_bancaria
 * @property string|null $operacao_conta_bancaria
 * @property string|null $pessoa_conta_bancaria
 * @property string|null $nome_cartao
 * @property string|null $valor_vt
 * @property Time $data_cadastro
 * @property Time|null $data_editado
 * @property Time|null $data_admissao
 * @property Time|null $data_demissao
 * @property int|null $tipo_demissao
 * @property string|null $observacoes_demissao
 * @property int $nivel_acesso
 * @property array|null $hash_acesso
 * @property string|null $hash_acesso_original
 * @property int|null $max_colaboradores
 * @property string|null $observacoes_historico
 * @property string|null $observacoes_avaliacao_exp
 * @property int|null $status
 * @property bool|null $ativo
 * @property bool|null $possui_apontamento_horas
 * @property bool|null $faz_somente_apontamento
 * @property Time|null $saldo_apontamentos
 * @property string|null $flag_ultimo_apontamento
 * @property Time|null $data_hora_ultimo_apontamento
 * @property bool|null $visualizacao_pilula_conhecimento
 * @property bool|null $visualizacao_rodape
 * @property Time|null $banco_horas_icom
 * @property Time|null $banco_horas_icom_2
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property Time|null $deleted_at
 */
class User extends AbstractEntity implements AuthEntityInterface
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => '?int',
        'tipo' => 'string',
        'url' => 'string',
        'nome' => 'string',
        'data_nascimento' => '?datetime',
        'sexo' => '?string',
        'depto' => '?string',
        'area' => '?string',
        'setor' => '?string',
        'cargo' => '?string',
        'funcao' => '?string',
        'municipio' => '?string',
        'local_trabalho' => '?string',
        'id_grupo' => '?int',
        'id_unidade' => '?int',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'id_cargo' => '?int',
        'id_funcao' => '?int',
        'foto' => 'string',
        'foto_descricao' => '?string',
        'cabecalho' => '?string',
        'imagem_inicial' => 'string',
        'tipo_tela_inicial' => 'int',
        'pagina_inicial' => '?string',
        'recolher_menu' => '?int',
        'imagem_fundo' => '?string',
        'video_fundo' => '?string',
        'assinatura_digital' => '?string',
        'tipo_vinculo' => '?int',
        'rg' => '?string',
        'cpf' => '?string',
        'cnpj' => '?string',
        'pis' => '?string',
        'razao_social' => '?string',
        'nome_fantasia' => '?string',
        'nome_mae' => '?string',
        'nome_pai' => '?string',
        'endereco' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'bairro' => '?string',
        'id_cidade' => '?int',
        'id_estado' => '?int',
        'cep' => '?string',
        'telefone' => '?string',
        'telefones' => '?string-json',
        'email' => 'string',
        'senha' => 'string',
        'token' => 'string',
        'email_verificado_em' => '?datetime',
        'email_anterior' => '?string',
        'endereco_ip1' => '?string',
        'endereco_ip2' => '?string',
        'geolocalizacao_1' => '?string',
        'geolocalizacao_2' => '?string',
        'matricula' => '?string',
        'codigo_pj' => '?string',
        'contrato' => '?string',
        'centro_custo' => '?string',
        'nome_banco' => '?string',
        'agencia_bancaria' => '?string',
        'conta_bancaria' => '?string',
        'tipo_conta_bancaria' => '?string',
        'operacao_conta_bancaria' => '?string',
        'pessoa_conta_bancaria' => '?string',
        'nome_cartao' => '?string',
        'valor_vt' => '?string',
        'data_cadastro' => 'datetime',
        'data_editado' => '?datetime',
        'data_admissao' => '?datetime',
        'data_demissao' => '?datetime',
        'tipo_demissao' => '?int',
        'observacoes_demissao' => '?string',
        'nivel_acesso' => 'int',
        'hash_acesso' => '?json',
        'max_colaboradores' => '?int',
        'observacoes_historico' => '?string',
        'observacoes_avaliacao_exp' => '?string',
        'status' => '?int',
        'saldo_apontamentos' => '?time',
        'flag_ultimo_apontamento' => '?string',
        'data_hora_ultimo_apontamento' => '?datetime',
        'banco_horas_icom' => '?string',
        'banco_horas_icom_2' => '?string',
        'visualizacao_pilula_conhecimento' => '?int',
        'visualizacao_rodape' => '?int',
    ];

    public function setTipo(?string $value = null): static
    {
        $this->attributes['tipo'] = UserTypeEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setSexo(?string $value = null): static
    {
        $this->attributes['sexo'] = GenderEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setTipoTelaInicial(?int $value = null): static
    {
        $this->attributes['tipo_tela_inicial'] = UserSplashScreenTypeEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setTipoVinculo(?int $value = null): static
    {
        $this->attributes['tipo_vinculo'] = UserBondTypeEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setTipoPessoaContaBancaria(?string $value = null): static
    {
        $this->attributes['tipo_pessoa_conta_bancaria'] = UserPersonKindEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setTipoContaBancaria(?string $value = null): static
    {
        $this->attributes['tipo_conta_bancaria'] = UserBankAccountTypeEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setTipoDemissao(?int $value = null): static
    {
        $this->attributes['tipo_demissao'] = UserDismissalTypeEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setStatus(?int $value = null): static
    {
        $this->attributes['status'] = UserStatusEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setNivelAcesso(?int $value = null): static
    {
        $this->attributes['nivel_acesso'] = UserAccessLevelEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setSenha(?string $value = null): static
    {
        if (strlen($value) > 0) {
            $this->attributes['senha'] = (new Auth)->encryptPassword($value);
        }
        return $this;
    }

    public function setCpf(?string $value): static
    {
        $this->attributes['cpf'] = preg_replace('/[^0-9]/', '', $value);
        return $this;
    }

    public function setCnpj(?string $value): static
    {
        $this->attributes['cnpj'] = preg_replace('/[^0-9]/', '', $value);
        return $this;
    }

    public function setPis(?string $value): static
    {
        $this->attributes['pis'] = preg_replace('/[^0-9]/', '', $value);
        return $this;
    }

    public function setRg(?string $value): static
    {
        $this->attributes['rg'] = preg_replace('/[^0-9xX]/', '', $value);
        return $this;
    }

    public function setCep(?string $value): static
    {
        $this->attributes['cep'] = preg_replace('/[^0-9]/', '', $value);
        return $this;
    }
}
