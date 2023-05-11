<?php

namespace App\Controllers\Platform;

use App\Controllers\BaseController;

class Histories extends BaseController
{
    public function index() :string
    {
        return view('platform/histories');
    }
}
