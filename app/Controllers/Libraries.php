<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Libraries extends BaseController
{
    public function index() :string
    {
        return view('libraries');
    }
}
