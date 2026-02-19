<?php

use App\Http\Controllers\Website2Controller;
use Illuminate\Support\Facades\Route;

Route::get('/website2',[Website2Controller::class,'index']);
