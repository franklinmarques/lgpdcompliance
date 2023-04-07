<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\User;

interface AuthModelInterface
{
    public function getByCredentials(?string $email = null, ?string $password = null): object|array|null;

    public function getBySession(): object|array|null;

    public function getCompany(AuthEntityInterface $authEntity): array|User|null;
}