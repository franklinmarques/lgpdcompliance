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
 * @property null|string $sexo
 * @property int|null $estado_civil
 * @property null|string $nome_mae
 * @property null|string $nome_pai
 * @property null|string $cpf
 * @property null|string $rg
 * @property null|string $rg_orgao_emissor
 * @property Time|null $rg_data_emissao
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
 * @property null|string $email
 * @property null|string $senha
 * @property string $token
 * @property Time|null $data_inscricao
 * @property null|string $fonte_contratacao
 * @property null|string $resumo_cv
 * @property null|string $profissao_cargo_funcao_1
 * @property null|string $profissao_cargo_funcao_2
 * @property Time|null $data_edicao
 * @property string $nivel_acesso
 * @property null|string $observacoes
 * @property null|string $arquivo_curriculo
 * @property null|string $arquivo_laudo_medico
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
        $this->attributes['sexo'] = GenderEnum::tryFrom($value)?->value;
        return $this;
    }

    public function setEstadoCivil(?int $value = null): static
    {
        $this->attributes['estado_civil'] = UserRecruitmentMaritalStatusEnum::tryFrom($value)?->value;
        return $this;
    }

    public function setStatus(?string $value = null): static
    {
        $this->attributes['status'] = UserRecruitmentStatusEnum::tryFrom($value)?->value;
        return $this;
    }

    public function setNivelAcesso(?string $value = null): static
    {
        $this->attributes['nivel_acesso'] = UserRecruitmentAccessLevelEnum::tryFrom($value)?->value;
        return $this;
    }
}
