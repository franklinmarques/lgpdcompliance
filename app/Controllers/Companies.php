<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Companies extends BaseController
{
    public function index() :string
    {
        return view('companies');
    }
}
