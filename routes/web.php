<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartDetailController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [AuthController::class, 'openLogin']);

Route::get('/registerPage', [AuthController::class, 'openRegister']);

Route::post('/login', [AuthController::class, 'login']);

Route::post('/register', [AuthController::class, 'register']);

Route::prefix('tokojedia/{userid}')->group(function(){
    // URL home -> /tokojedia/home
    Route::get('/home', [ProductController::class, 'openHome']);

    Route::post('/home/search', [ProductController::class, 'search']);

    Route::get('/profile', [AuthController::class, 'openProfile']);

    Route::get('/transactionHistory', [TransactionController::class, 'openTransactionHistory']);

    Route::get('/mycart', [CartDetailController::class, 'openMyCart']);

    Route::get('/manageProduct', [ProductController::class, 'openManage']);

    Route::get('/createProduct/{shopid}', [ProductController::class, 'openCreate']);

    Route::get('/updateProduct/{shopid}/{productid}', [ProductController::class, 'openUpdate']);

    Route::get('/shop/{shopid}', [ProductController::class, 'openDetailShop']);

    Route::get('/product/{productid}', [ProductController::class, 'openDetailProduct']);

    Route::post('/order', [TransactionController::class, 'openOrder']);
});

Route::name('logic.')->group(function(){

    Route::patch('/updateAddress/{id}', [AuthController::class, 'updateAddress'])->name('address');

    Route::post('/createShop/{userid}', [ShopController::class, 'createShop'])->name('createShop');

});

Route::name('logicProduct.')->group(function(){

    Route::post('/createProduct/{shopid}/{userid}', [ProductController::class, 'create'])->name('create');

    Route::patch('/updateProduct/{productid}/{userid}', [ProductController::class, 'update'])->name('update');

    Route::delete('/deleteProduct/{productid}', [ProductController::class, 'delete'])->name('delete');

});

Route::name('logicTransaction.')->group(function(){

    Route::post('/addCart/{productid}/{userid}', [CartDetailController::class, 'addToCart'])->name('addCart');

    Route::post('/removeCart/{productid}/{userid}', [CartDetailController::class, 'removeFromCart'])->name('removeCart');

    Route::post('/tokojedia/{userid}/orders/invalid', [TransactionController::class, 'createTransaction'])->name('createTransaction');

});
