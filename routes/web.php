<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PHPMailerController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('home',[HomeController::class, 'index']);
Route::get('about',[HomeController::class, 'about']);
Route::get('service',[HomeController::class, 'service']);
Route::get('calibration',[HomeController::class, 'calibration']);
Route::get('R&D',[HomeController::class, 'Research']);
Route::get('contact',[HomeController::class, 'contact']);
Route::get('compliance',[HomeController::class, 'compliance']);
Route::get('document',[HomeController::class, 'document']);


Route::get('/products',[ProductController::class, 'index']);
Route::get('/products-view/{id}', [ProductController::class, 'show'])->name('products.show');

// In routes/web.php
Route::get('/get-categories', [ProductController::class, 'getCategories'])->name('get.categories');

Route::get('/Products-view/{category_id}', [ProductController::class, 'viewProductsByCategory']);



Route::post('/contactsent', [PHPMailerController::class, 'contactmail'])->name('contact.contactmail');