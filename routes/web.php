<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProductController2;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/music', [HomeController::class, 'music']);
Route::get('/video', [HomeController::class, 'video']);
Route::get('/events', [HomeController::class, 'event']);
Route::get('/contactus', [HomeController::class, 'contact']);

Route::get('/users', [HomeController::class, 'user']);
Route::get('/audiocomment', [HomeController::class, 'audiocomment']);

Route::get('/add', [HomeController::class, 'addprod']);
Route::get('/add2', [HomeController::class, 'addprod2']);
// Route::get('/show', [HomeController::class, 'showprod']);
Route::post('/adddata', [ProductController::class, 'store']);
Route::post('/adddata2', [ProductController2::class, 'store']);
Route::post('/adddata3', [CommentController::class, 'store']);
Route::get('/show', [ProductController::class, 'index'])->name("productshow");
Route::get('/show2', [ProductController2::class, 'index'])->name("productshow2");


Route::get('/productss/{id}', [ProductController::class, 'status']);
Route::get('/products/{id}', [ProductController2::class, 'status']);

Route::get('/productss/{id}/deletee', [ProductController::class, 'destroy']);
Route::get('/productss/{id}/editt', [ProductController::class, 'edit']);
Route::post('/productss/{id}/updatee', [ProductController::class, 'update']);

Route::get('/products/{id}/delete', [ProductController2::class, 'destroy']);
Route::get('/products/{id}/edit', [ProductController2::class, 'edit']);
Route::post('/products/{id}/update', [ProductController2::class, 'update']);


Route::get('/comment/{id}/deletea', [CommentController::class, 'destroy']);

Route::post('/cart/{id}', [ProductController::class, 'cart']);
Route::get('/viewcart', [ProductController::class, 'cartdetail']);