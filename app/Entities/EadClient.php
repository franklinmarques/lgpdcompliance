<?php

namespace App\Entities;

use App\Enums\ActiveInactiveStatusEnum;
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
 * @property null|string $foto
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
        $this->attributes['status'] = ActiveInactiveStatusEnum::tryFrom($value)?->value;
        return $this;
    }
}
