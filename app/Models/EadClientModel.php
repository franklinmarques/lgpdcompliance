<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\EadClient;
use App\Entities\User;
use JetBrains\PhpStorm\ExpectedValues;

class EadClientModel extends AuthModel implements AuthModelInterface
{
    protected $table = 'ead_clientes';
    protected $returnType = EadClient::class;

    public function getByCredentials(?string $email = null, ?string $password = null): object|array|null
    {
        return $this->setTable('ead_clientes a')
            ->select('a.*, b.id AS id_empresa, b.url, b.cabecalho', false)
            ->select("'cliente' AS tipo", false)
            ->select('NULL AS nivel_acesso', false)
            ->select('NULL AS hash_acesso', false)
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where(['a.email' => $email, 'a.senha' => $password])
            ->first();
    }

    public function getBySession(): object|array|null
    {
        if (session('tipo') !== 'cliente') {
            return null;
        }
        return $this->where('id', session('id'))->first();
    }

    public function getCompany(#[ExpectedValues([EadClient::class])] AuthEntityInterface $authEntity): array|User|null
    {
        if (!is_a($authEntity, EadClient::class)) {
            return null;
        }
        return parent::company($authEntity);
    }
}
