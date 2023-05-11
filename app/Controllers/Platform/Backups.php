<?php

namespace App\Controllers\Platform;

use App\Controllers\BaseController;

class Backups extends BaseController
{
    public function index() :string
    {
        return view('platform/backups');
    }
}
