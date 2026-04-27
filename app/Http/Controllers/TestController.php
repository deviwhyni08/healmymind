<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return view('consult.index'); // ubah sesuai nama file view kamu
    }

    public function terapi()
    {
        return view('consult.terapi'); // ubah sesuai nama file view kamu
    }
}
