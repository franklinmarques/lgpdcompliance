<?php

namespace App\Controllers;

use App\Entities\AuthEntityInterface;
use App\Enums\CompanyStatusEnum;
use App\Enums\UserSplashScreenTypeEnum;
use App\Libraries\Auth;
use App\Models\AuthModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Profile extends BaseController
{
    use ResponseTrait;

    private AuthEntityInterface|null $user;

    /**
     * @throws ReflectionException
     */
    public function __construct()
    {
        $auth = new Auth;
        if (empty($this->user = $auth->user)) {
            $auth->logout();
        }
    }

    public function index(): string
    {
        $data = [
            'user' => $this->user,
            'empresasStatus' => CompanyStatusEnum::labels(),
            'tiposTelaInicial' => UserSplashScreenTypeEnum::dropdown(),
        ];
        return view('profile', $data);
    }

    /**
     * @throws ReflectionException
     */
    public function save(): ResponseInterface
    {
        $this->user->fill($this->request->getPost());
        $authModel = new AuthModel;
        if (!$authModel->validate($this->user)) {
            return $this->fail($authModel->errors(), 422);
        }
        if (!$authModel->save($this->user)) {
            return $this->failServerError(message: $authModel->errors());
        }
        return $this->respondUpdated([
            'retorno' => 1,
            'aviso' => 'Perfil atualizado com sucesso!',
            'redireciona' => 1,
            'pagina' => site_url('profile'),
        ]);
    }
}
