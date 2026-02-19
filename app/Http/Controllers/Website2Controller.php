<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Website2Controller extends Controller
{
     public function index(){
        return view('website2.include.allinclude');
    }
}
