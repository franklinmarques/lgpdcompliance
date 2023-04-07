<?php

namespace App\Entities;

use App\Enums\EadClientStatusEnum;
use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string $cliente
 * @property string $email
 * @property string $senha
 * @property string $token
 * @property string|null $foto
 * @property Time $data_cadastro
 * @property Time|null $data_edicao
 * @property int $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EadClient extends Entity implements AuthEntityInterface
{
    public function setStatus(?int $value = null): static
    {
        $this->attributes['status'] = EadClientStatusEnum::tryFrom($value)->value ?? null;
        return $this;
    }
}
