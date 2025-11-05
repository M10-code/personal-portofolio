<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ContactController;




Auth::routes();
Route::group(['middleware' => 'auth'], function(){
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('user', UserController::class);
Route::resource('roles', RoleController::class);
Route::resource('company', CompanyController::class);


Route::resource('slider', SliderController::class);
Route::resource('service', ServiceController::class);
Route::resource('project', ProjectController::class);
Route::resource('about', AboutController::class);
Route::resource('testimonial', TestimonialController::class);
// Route::resource('contact', ContactController::class);

});


// frontend all 
Route::get('/', [FrontendController::class,'welcome']);
Route::resource('contact', ContactController::class);


