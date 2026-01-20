<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmController; 
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConttactController; 
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route untuk halaman utama (publik)
Route::get('/', [FilmController::class, 'welcome'])->name('welcome');

// Route untuk detail film yang dilihat user (publik)
Route::get('/films/user/{id}', [FilmController::class, 'showuser'])->name('films.showuser');

// Route untuk halaman About
Route::get('/about', function () {
    return 'Halaman About';
});

// Contoh route dengan parameter
Route::get('/user/{name}', function ($name) {
    return 'Halo, ' . $name;
});

// Contoh route dengan lempar data ke view
Route::get('/profile', function () {
    $data = [
        'name' => 'Denny Chandra',
        'age' => 25,
    ];
    return view('profile', compact('data'));
});

// Route untuk halaman contact menggunakan controller
Route::get('/contact', [ConttactController::class, 'index']);

// Route untuk login dan logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Cart Routes (dapat diakses tanpa login)
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

// Route yang memerlukan autentikasi
Route::middleware('auth')->group(function () {
    // Resource route untuk Film (CRUD)
    Route::resource('films', FilmController::class);

    // Resource route untuk Kategori (CRUD)
    Route::resource('categories', CategoryController::class);
});