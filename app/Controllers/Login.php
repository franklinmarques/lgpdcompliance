<?php

namespace App\Controllers;

use App\Libraries\Auth;
use Exception;
use ReflectionException;

class Login extends BaseController
{
    /**
     * @throws Exception
     */
    public function index(): string
    {
//        $db = db_connect();
//        $row = $db->query('SELECT * FROM usuarios WHERE id = 78')->getRow();
//        dd($row);
        return view('login');
    }

    /**
     * @throws ReflectionException
     */
    public function signUp()
    {
        $auth = new Auth($this->request->getPost());
        if (!$auth->login()) {
            dd($auth->errors());
            exit(json_encode(['retorno' => 0, 'aviso' => $auth->errors()]));
        }
        return json_encode([
            'retorno' => 1,
            'aviso' => 'Login efetuado com sucesso!',
            'redireciona' => 1,
            'pagina' => site_url('home'),
        ]);
    }

    /**
     * @throws ReflectionException
     */
    public function restore(): bool|string
    {
        $data = $this->signUp();
        unset($data['pagina']);
        unset($data['redireciona']);
        return json_encode($data);
    }
}
