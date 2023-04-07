<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\Candidate;
use App\Entities\User;
use JetBrains\PhpStorm\ExpectedValues;

class CandidateModel extends AuthModel implements AuthModelInterface
{
    protected $table = 'candidatos';
    protected $returnType = Candidate::class;

    public function getByCredentials(?string $email = null, ?string $password = null): object|array|null
    {
        return $this->setTable('candidatos a')
            ->select('a.*, b.id AS id_empresa, b.url, b.cabecalho', false)
            ->select("'candidato_externo' AS tipo", false)
            ->select('NULL AS nivel_acesso', false)
            ->select('NULL AS hash_acesso', false)
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where(['a.email' => $email, 'a.senha' => $password])
            ->first();
    }

    public function getBySession(): object|array|null
    {
        if (session('tipo') !== 'candidato_externo') {
            return null;
        }
        return $this->where('id', session('id'))->first();
    }

    public function getCompany(#[ExpectedValues([Candidate::class])] AuthEntityInterface $authEntity): array|User|null
    {
        if (!is_a($authEntity, Candidate::class)) {
            return null;
        }
        return parent::company($authEntity);
    }
}
