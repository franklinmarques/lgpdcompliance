<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\UserRecruitment;
use App\Entities\User;
use JetBrains\PhpStorm\ExpectedValues;

class UserRecruitmentModel extends AuthModel implements AuthModelInterface
{
    protected $table = 'recrutamento_usuarios';
    protected $returnType = UserRecruitment::class;

    public function getByCredentials(?string $email = null, ?string $password = null): object|array|null
    {
        return $this->setTable('recrutamento_usuarios a')
            ->select('a.*, b.url, b.cabecalho', false)
            ->select("IF(a.nivel_acesso = 'E', 'candidato_externo', 'candidato') AS tipo", false)
            ->select('NULL AS hash_acesso', false)
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where(['a.email' => $email, 'a.senha' => $password])
            ->first();
    }

    public function getBySession(): object|array|null
    {
        if (session('tipo') !== (session('nivel') === 'E' ? 'candidato_externo' : 'candidato')) {
            return null;
        }
        return $this->where('id', session('id'))->first();
    }

    public function getCompany(#[ExpectedValues([UserRecruitment::class])] AuthEntityInterface $authEntity): array|User|null
    {
        if (!is_a($authEntity, UserRecruitment::class)) {
            return null;
        }
        return parent::company($authEntity);
    }
}
