<?php

namespace App\Controllers;

use Exception;

class ForgotPassword extends BaseController
{
    /**
     * @throws Exception
     */
    public function index(): string
    {
        return view('forgot_password');
    }

    public function forgotPassword()
    {

    }
}
