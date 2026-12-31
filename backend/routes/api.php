<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\BookController;
use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\OrderController;
use App\Http\Controllers\api\NotificationController;
use App\Http\Controllers\api\WalletController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// تسجيل الدخول والتسجيل
Route::middleware('guest:sanctum')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});


// كل المستخدمين المسجلين
  Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // الكتب والتصنيفات
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);

    // الإشعارات
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);

    // الملف الشخصي وتسجيل الخروج
    Route::get('/profile', [AuthController::class, 'myProfile']);
    Route::delete('/logout', [AuthController::class, 'logout']);


    // المستعير
    Route::middleware('customer')->group(function () {

        // الطلبات
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);

        // الدفع والإلغاء
        Route::post('/orders/{order}/pay', [OrderController::class, 'pay']);
        Route::delete('/orders/{order}/items/{item}', [OrderController::class, 'cancelItem']);

        // المحفظة
        Route::get('/wallet', [WalletController::class, 'show']);
        Route::get('/wallet/transactions', [WalletController::class, 'transactions']);

        // المفضلة
        Route::get('/favorites', [FavoriteController::class, 'index']);
        Route::post('/favorites', [FavoriteController::class, 'store']);
        Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy']);
    });


    // صاحب المكتبة
    Route::middleware('admin')->group(function () {

        Route::get('/owner/orders', [OrderController::class, 'ownerIndex']);

        // شحن محفظة المستعير
        Route::post('/owner/customers/{user}/wallet/deposit', [WalletController::class, 'deposit']);
    });

});