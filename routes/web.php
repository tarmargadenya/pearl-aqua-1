<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AquaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;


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




// 🌍 Public (everyone can view)
Route::get('/', [AquaController::class, 'index'])->name('index');
Route::get('/index', [AquaController::class, 'index'])->name('index');
Route::get('/about', [AquaController::class, 'about'])->name('about');
Route::get('/blog', [AquaController::class, 'blog'])->name('blog');
Route::get('/projects', [AquaController::class, 'projects'])->name('projects');
Route::get('/involved', [AquaController::class, 'involved'])->name('involved');
Route::get('/contact', [AquaController::class, 'contact'])->name('contact');
Route::post('/contact', [AquaController::class, 'store'])->name('store');

// 🔒 Protected (admin only)
Route::middleware(['auth'])->group(function () {
    Route::get('/retrieve', [AquaController::class, 'retrieve'])->name('retrieve');
    Route::get('/edit/{id}', [AquaController::class, 'edit'])->name('edit');
    Route::patch('/update/{id}', [AquaController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [AquaController::class, 'delete'])->name('delete');
});
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

// Breeze authentication routes
require __DIR__.'/auth.php';


