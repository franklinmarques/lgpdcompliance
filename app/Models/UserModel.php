<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\User;
use JetBrains\PhpStorm\ExpectedValues;

class UserModel extends AuthModel implements AuthModelInterface
{
    protected $table = 'usuarios';
    protected $returnType = User::class;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'id_empresa',
        'nome',
        'email',
        'senha',
        'status',
        'nivel_acesso',
        'pagina_inicial',
        'id_grupo',
        'id_unidade',
        'id_depto',
        'id_area',
        'id_setor',
        'id_cargo',
        'id_funcao',
        'tipo_vinculo',
        'tipo_tela_inicial',
        'observacoes_historico',
    ];

    protected $validationRules = [
        'nome' => 'required|alpha_space|max_length[255]',
        'email' => 'required|valid_email|max_length[255]',
        'senha' => 'max_length[255]',
        'pagina_inicial' => 'max_length[255]',
        'observacoes' => 'max_length[65535]',
    ];

    public function getByCredentials(?string $email = null, ?string $password = null): object|array|null
    {
        return $this->where(['email' => $email, 'senha' => $password])->first();
    }

    public function getBySession(): object|array|null
    {
        return $this->where(['id' => session('id'), 'tipo' => session('tipo')])->first();
    }

    public function getCompany(#[ExpectedValues([User::class])] AuthEntityInterface $authEntity): array|User|null
    {
        if (!is_a($authEntity, User::class)) {
            return null;
        }
        return match ($authEntity->tipo) {
            'administrador', 'empresa' => $authEntity,
            default => $this->find($authEntity->id_empresa),
        };
    }
}
