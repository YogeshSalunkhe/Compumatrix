<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\UserAuthController;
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

Route::get('/', function () {
    return view('welcome');
});

// User Auth
Route::get('/login', [UserAuthController::class, 'loginForm'])->name('user.login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login');

Route::get('/register', [UserAuthController::class, 'registerForm'])->name('user.register');
Route::post('/register', [UserAuthController::class, 'register'])->name('user.register.post');

Route::middleware(['admin.auth'])->group(function () {

    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    
    Route::resource('/admin/products', AdminProductController::class)->names('admin.products');
   
    Route::post('/admin/products/toggle/{id}', [AdminProductController::class, 'toggle'])
        ->name('admin.products.toggle');
});


Route::middleware('user.auth')->group(function () {
    Route::get('/home', function() {
        return view('auth.home');
    })->name('user.home');

    // Route::get('/products', function() {
    //     return view('products.index');
    // })->name('user.products');
});

Route::post('/logout', function() {
    Auth::logout();
    return redirect('/')->with('success', 'Logged out successfully.');
})->name('user.logout');

