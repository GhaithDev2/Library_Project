<?php

use App\Http\Controllers\web\AuthController;
use App\Http\Controllers\api\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('login/form',[AuthController::class,'loginForm'])->name('login');



Route::get('categories',[CategoryController::class,'index'])->name('categories.index');
// Route::get('test',function(){
//     return view('test');
// });
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
