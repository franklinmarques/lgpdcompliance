<?php

namespace App\Controllers\TrainingPrograms;

use App\Controllers\BaseController;

class TrainingAlocations extends BaseController
{
    public function index() :string
    {
        return view('training_programs/training_alocations');
    }
}
