<?php

namespace App\Controllers\TrainingPrograms;

use App\Controllers\BaseController;

class Trainings extends BaseController
{
    public function index() :string
    {
        return view('training_programs/trainings');
    }
}
