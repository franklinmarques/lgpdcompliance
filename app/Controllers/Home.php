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
    public function logout(): RedirectResponse
    {
        return (new Auth)->logout();
    }
}
