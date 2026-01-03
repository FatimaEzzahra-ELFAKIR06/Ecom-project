<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ChartController;


Route::get('/prods', [ProductController::class, 'index'])->name('product');
Route::get('/prods/search',[ProductController::class,'search'])->name('searchpro');

Route::get('/create',[ProductController::class,'create'])->name('prform');
Route::post('/store',[ProductController::class,'store'])->name('productadd');
Route::post('/prods/update',[ProductController::class,'update'])->name('uppro');

Route::get('/cart',[ChartController::class,'Showchart'])->name('Showchart');
Route::post('/cart/add',[ChartController::class,'addtocart'])->name('addtocart');
Route::get('/order/confirm', [ChartController::class, 'confirmOrder'])->name('order.confirm');
Route::post('/order/store', [ChartController::class, 'storeOrder'])->name('order.store');
Route::get('/cart/remove/{id}', [ChartController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/order/{id}/pdf', [ChartController::class, 'downloadOrderPDF'])->name('order.pdf');
Route::get('/order/{id}/email', [ChartController::class, 'sendEmail'])->name('order.email');






Route::get('/prods/{id}',[ProductController::class,'show'])->name('proshow');
Route::get('/prods/{id}/del',[ProductController::class,'del'])->name('prodel');
Route::get('/prods/{id}/edit',[ProductController::class,'edit'])->name('proedit');

Route::get('/login',[UsersController::class,'formAuth'])->name('login');
Route::post('/login',[UsersController::class,'login'])->name('loginpost');

Route::get('/register', [UsersController::class, 'formRegister'])->name('register');
Route::post('/registerpost', [UsersController::class, 'register'])->name('registerpost');
Route::get('/logout',[UsersController::class,'logout'])->name('LogOut');

// Logout

    // return view('welcome');;
    ?>
