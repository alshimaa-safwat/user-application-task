<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Front\AuthController;
use Illuminate\Support\Facades\Route;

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

Route::get('login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware('guest');
Route::get('register', [AuthController::class, 'showRegisterForm'])->middleware('guest')->name('register');
Route::post('register', [AuthController::class, 'register'])->middleware('guest');

// لو المستخدم داخل
Route::middleware('auth')->group(function () {
    Route::get('/application', [ApplicationController::class, 'create'])->name('application.create');
    Route::post('/application', [ApplicationController::class, 'store'])->name('application.store');
    Route::get('/application/success', [ApplicationController::class, 'success'])->name('application.success');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});




