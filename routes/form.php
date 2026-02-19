<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

Route::get('/form',[FormController::class,'index'])->name('form.app');
Route::get('/form/create',[FormController::class,'create'])->name('form.create');
// Route::post('/form/store',[FormController::class,'store'])->name('form.store');


Route::get('/adminf',[AdminController::class,'index'])->name('admin.index');
Route::get('/admin/approve/{id}',[AdminController::class,'approve'])->name('admin.approve');
Route::get('/admin/decline/{id}',[AdminController::class,'decline'])->name('admin.decline');
Route::post('/admin/store',[AdminController::class,'store'])->name('admin.store');

