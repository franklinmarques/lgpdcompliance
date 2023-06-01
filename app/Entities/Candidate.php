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
 * @property null|string $sexo
 * @property int|null $estado_civil
 * @property null|string $nome_mae
 * @property null|string $nome_pai
 * @property null|string $cpf
 * @property null|string $rg
 * @property null|string $pis
 * @property null|string $logradouro
 * @property int|null $numero
 * @property null|string $complemento
 * @property null|string $bairro
 * @property int|null $cidade
 * @property int|null $estado
 * @property null|string $cep
 * @property int|null $escolaridade
 * @property int|null $deficiencia
 * @property null|string $foto
 * @property string $telefone
 * @property string $email
 * @property string $senha
 * @property string $token
 * @property Time|null $data_inscricao
 * @property null|string $fonte_contratacao
 * @property Time|null $data_edicao
 * @property string $nivel_acesso
 * @property null|string $url
 * @property null|string $arquivo_curriculo
 * @property string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class Candidate extends Entity implements AuthEntityInterface
{
    public function setSexo(?string $value = null): static
    {
        $this->attributes['sexo'] = GenderEnum::tryFrom($value)?->value;
        return $this;
    }

    public function setEstadoCivil(?int $value = null): static
    {
        $this->attributes['estado_civil'] = UserRecruitmentMaritalStatusEnum::tryFrom($value)?->value;
        return $this;
    }

    public function setNivelAcesso(?int $value = null): static
    {
        $this->attributes['nivel_acesso'] = CandidateAccessLevelEnum::tryFrom($value)?->value;
        return $this;
    }

    public function setStatus(?string $value = null): static
    {
        $this->attributes['status'] = CandidateStatusEnum::tryFrom($value)?->value;
        return $this;
    }
}
