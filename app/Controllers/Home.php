<?php

namespace App\Controllers;

use App\Libraries\Auth;
use CodeIgniter\HTTP\RedirectResponse;
use ReflectionException;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    /**
     * @throws ReflectionException
     */
    public function restoreSession()
    {
        $auth = new Auth($this->request->getPost());
        if (!$auth->login()) {
            return $this->response->setJSON($auth->errors())->setStatusCode(400);
        }
        return $this->response->setJSON(['message' => 'Login efetuado com sucesso!']);
    }

    /**
     * @throws ReflectionException
     */
    public function logout(): RedirectResponse
    {
        return (new Auth)->logout();
    }
}
