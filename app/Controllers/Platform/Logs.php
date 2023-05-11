<?php

namespace App\Controllers\Platform;

use App\Controllers\BaseController;

class Logs extends BaseController
{
    public function index() :string
    {
        return view('platform/logs');
    }
}
