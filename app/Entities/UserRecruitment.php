<?php

namespace App\Entities;

use App\Enums\UserRecruitmentMaritalStatusEnum;
use App\Enums\UserRecruitmentAccessLevelEnum;
use App\Enums\UserRecruitmentStatusEnum;
use App\Enums\GenderEnum;
use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property Time|null $data_nascimento
 * @property string|null $sexo
 * @property int|null $estado_civil
 * @property string|null $nome_mae
 * @property string|null $nome_pai
 * @property string|null $cpf
 * @property string|null $rg
 * @property string|null $rg_orgao_emissor
 * @property Time|null $rg_data_emissao
 * @property string|null $pis
 * @property string|null $logradouro
 * @property int|null $numero
 * @property string|null $complemento
 * @property string|null $bairro
 * @property int|null $cidade
 * @property int|null $estado
 * @property string|null $cep
 * @property int|null $escolaridade
 * @property int|null $deficiencia
 * @property string|null $foto
 * @property string $telefone
 * @property string|null $email
 * @property string|null $senha
 * @property string $token
 * @property Time|null $data_inscricao
 * @property string|null $fonte_contratacao
 * @property string|null $resumo_cv
 * @property string|null $profissao_cargo_funcao_1
 * @property string|null $profissao_cargo_funcao_2
 * @property Time|null $data_edicao
 * @property string $nivel_acesso
 * @property string|null $observacoes
 * @property string|null $arquivo_curriculo
 * @property string|null $arquivo_laudo_medico
 * @property string $status
 * @property bool|null $status_aceite
 * @property Time|null $data_hora_aceite
 * @property bool|null $spa
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UserRecruitment extends Entity implements AuthEntityInterface
{
    public function setSexo(?string $value = null): static
    {
        $this->attributes['sexo'] = GenderEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setEstadoCivil(?int $value = null): static
    {
        $this->attributes['estado_civil'] = UserRecruitmentMaritalStatusEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setStatus(?string $value = null): static
    {
        $this->attributes['status'] = UserRecruitmentStatusEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setNivelAcesso(?string $value = null): static
    {
        $this->attributes['nivel_acesso'] = UserRecruitmentAccessLevelEnum::tryFrom($value)->value ?? null;
        return $this;
    }
}
