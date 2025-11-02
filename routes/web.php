<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

//rute GET sederhana
Route::get('/hello', function () {
    return 'Hello, World!';
});

//rute GET dengan parameter
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});

//rute GET parameter opsional
Route::get('/post/{id?}', function ($id = null) {   
    return $id ? "Post ID: " . $id : "All Posts";
});

//rute dengan Penamaan
Route::get('/home', function () {
    return 'Welcome to the Home Page';
})->name('home');

//Menggunakan rute bernama untuk pengalihan
Route::get('/redirect-home', function () {
    return redirect()->route('home');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'RoleCheck:admin'])->name('dashboard');

Route::middleware('auth', 'verified', 'RoleCheck:admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/products', [ProductController::class, 'index'])->name("product-index");
Route::get ('/products/create', [ProductController::class, 'create'])->name("product-create");
Route::post('/products', [ProductController::class, 'store'])->name("product-store");
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name("product-edit");
Route::put('/products/{id}', [ProductController::class, 'update'])->name("product-update");
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name("product-delete");
Route::get('/products/{id}', [ProductController::class, 'show'])->name("product-detail");
Route::get('/products/export/excel', [ProductController::class, 'exportExcel'])->name('product-export-excel');
Route::get('/products/export/pdf', [ProductController::class, 'exportPdf'])->name('product-export-pdf');
Route::get('/products/export/jpg', [ProductController::class, 'exportJpg'])->name('product-export-jpg');

require __DIR__.'/auth.php';

