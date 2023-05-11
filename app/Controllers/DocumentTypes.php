<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class DocumentTypes extends BaseController
{
    public function index() :string
    {
        return view('document_types');
    }
}
