<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\web\AuthController;
use App\Http\Controllers\web\BookController;
use App\Http\Controllers\web\CategoryController;
use App\Http\Controllers\web\OrderController as WebOrderController;use Illuminate\Support\Facades\Route;
use App\Http\Controllers\web\WalletController as WebWalletController;
// Route::get('/', function () {
//     return view('welcome');
// });




Route::middleware('guest')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('login/form', [AuthController::class, 'loginForm'])->name('login');
})->withoutMiddleware('admin');




Route::middleware(['auth', 'admin'])->group(function () {



    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    //Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard')->withoutMiddleware('admin');

    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    // Route::get('test',function(){
    //     return view('test');
    // });
    Route::post('categories/store', [CategoryController::class, 'store'])->name('categories.store');

    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::put('/orders/{order}/status', [WebOrderController::class, 'updateStatus'])->name('orders.updateStatus');    // // صاحب المكتبة
    Route::post('/customers/{user}/wallet/deposit', [WebWalletController::class, 'deposit'])->name('customers.wallet.deposit');
   Route::put('/orders/{order}/payment', [WebOrderController::class, 'updatePaymentStatus'])->name('orders.updatePayment');



    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');


    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
