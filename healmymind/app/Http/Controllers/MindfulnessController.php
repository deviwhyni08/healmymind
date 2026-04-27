<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MindfulnessController extends Controller
{
    public function index()
    {
        return view('classmindfulness');
    }
}
