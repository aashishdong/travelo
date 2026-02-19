<?php

use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;


Route::get('/',[WebsiteController::class,'index']);
Route::get('/home/home_one',[WebsiteController::class,'home_one'])->name('home_one');
Route::get('/home/home_hotel',[WebsiteController::class,'home_hotel'])->name('home_hotel');
Route::get('/home/home_flight',[WebsiteController::class,'home_flight'])->name('home_flight');
Route::get('/home/home_activity',[WebsiteController::class,'home_activity'])->name('home_activity');
Route::get('/home/destination',[WebsiteController::class,'destination'])->name('destination.index');
Route::get('/home/destination-show/{id}',[WebsiteController::class,'destination_show'])->name('destination_show');
Route::get('/home/tour-show/{id}',[WebsiteController::class,'tour_show'])->name('tour_show');
Route::get('/home/blog-show/{id}',[WebsiteController::class,'blog_show'])->name('blog_show');
Route::get('/home/category-show/{id}',[WebsiteController::class,'category_show'])->name('category_show');











Route::get('/try',function(){
    return view('learn.layout.home');
});
