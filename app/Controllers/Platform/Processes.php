<?php

namespace App\Controllers\Platform;

use App\Controllers\BaseController;

class Processes extends BaseController
{
    public function index() :string
    {
        return view('platform/processes');
    }
}
