<?php

namespace App\Controllers;

class ResetPassword extends BaseController
{
    public function index(): string
    {
        return view('reset_password');
    }

    public function reset()
    {

    }
}
