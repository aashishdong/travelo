<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index(){
       
        return view('backendandfrontend.app');
    }

    public function create(){
        return view('backendandfrontend.form.create');
    }
    
}
