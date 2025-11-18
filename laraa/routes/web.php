<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;


 Route::get('/',function () {
   return view('layout');
});
Route::view('admin-login','admin-login');

Route::post('/admin-login',[AdminsController::class,'login']);
Route::get('/dashboard',[AdminsController::class,'dashboard']);
Route::get('users',[DataController::class,'users']);
Route::get('/mail-test',[MailController::class,'Mail']);
// this route for create page
Route::get('/product/create',[ProductController::class,'create']);
//
Route::get('/contact', [ContactController::class, 'create'])->name('create');
Route::post('/contact', [ContactController::class, 'store'])->name('store');
