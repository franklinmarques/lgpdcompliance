<?php

namespace App\Entities;

use App\Enums\CandidateAccessLevelEnum;
use App\Enums\CandidateStatusEnum;
use App\Enums\UserRecruitmentMaritalStatusEnum;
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
 * @property string $email
 * @property string $senha
 * @property string $token
 * @property Time|null $data_inscricao
 * @property string|null $fonte_contratacao
 * @property Time|null $data_edicao
 * @property string $nivel_acesso
 * @property string|null $url
 * @property string|null $arquivo_curriculo
 * @property string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class Candidate extends Entity implements AuthEntityInterface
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

    public function setNivelAcesso(?int $value = null): static
    {
        $this->attributes['nivel_acesso'] = CandidateAccessLevelEnum::tryFrom($value)->value ?? null;
        return $this;
    }

    public function setStatus(?string $value = null): static
    {
        $this->attributes['status'] = CandidateStatusEnum::tryFrom($value)->value ?? null;
        return $this;
    }
}
