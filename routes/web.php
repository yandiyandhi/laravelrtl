<?php

use App\Models\Category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\KuantitasController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\RakController;
use Symfony\Component\Routing\Route as RoutingRoute;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::controller(KuantitasController::class)->group(function () {
        Route::get('/kuantitas', 'index')->name('kuantitas.index');
        Route::POST('/kuantitas', 'store')->name('kuantitas.store');
        Route::PUT('/kuantitas/{kuantitas}', 'update')->name('kuantitas.update');
        Route::delete('/kuantitas/{kuantitas}', 'destroy')->name('kuantitas.destroy');
    });

    Route::controller(LevelController::class)->group(function () {
        Route::get('/level', 'index')->name('level.index');
        Route::POST('/level', 'store')->name('level.store');
        Route::PUT('/level/{level}', 'update')->name('level.update');
        Route::delete('/level/{level}', 'destroy')->name('level.destroy');
    });

    Route::controller(RakController::class)->group(function () {
        Route::POST('/rak', 'store')->name('rak.store');
        Route::PUT('/rak/{rak}', 'update')->name('rak.update');
        Route::delete('/rak/{rak}', 'destroy')->name('rak.destroy');
    });

    Route::controller(ProductController::class)->group(function () {
        Route::get('/products', 'index')->name('product.index');
        Route::post('/product', 'store')->name('product.store');
        Route::PUT('/product/{product}', 'update')->name('product.update');
        Route::delete('/product/{product}', 'destroy')->name('product.destroy');
    });

    Route::controller(CategoryController::class)->group(function () {
        Route::get('/categories', 'index')->name('category.index');
        Route::post('/category', 'store')->name('category.store');
        Route::PUT('/category/{category}', 'update')->name('category.update');
        Route::delete('/category/{category}', 'destroy')->name('category.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';