<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Backlogs extends BaseController
{
    public function index() :string
    {
        return view('backlogs');
    }
}
