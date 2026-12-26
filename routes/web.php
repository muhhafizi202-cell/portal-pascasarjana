<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeminarController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\User;
use App\Http\Controllers\Admin\JadwalSeminarController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/seminar', [SeminarController::class, 'index'])->name('seminar.index');
Route::get('/seminar/{slug}', [SeminarController::class, 'show'])->name('seminar.show');


// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin (wajib login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::resource('seminar', JadwalSeminarController::class)->except(['show']);

    // Khusus role admin (editor akan otomatis ditolak 403 Forbidden)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', function () {
            $users = User::all();
            return response()->json($users);
        })->name('users.index');
    });
});