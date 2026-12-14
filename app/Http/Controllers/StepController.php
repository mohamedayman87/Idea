<?php

namespace App\Http\Controllers;

use App\Models\Step;
use Illuminate\Http\Request;

class StepController extends Controller
{
    public function update(Step $step){
    $step->update(['finished' => !$step->finished]);
    return back();
    }
    
}
