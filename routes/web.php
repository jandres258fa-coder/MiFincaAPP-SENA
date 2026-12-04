<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FincaController;
use App\Http\Controllers\PotreroController;
use App\Http\Controllers\AnimalController;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
 Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
 Route::post('/login', [AuthController::class, 'login'])->name('login.store');
 Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
 Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
});
Route::middleware('auth')->group(function () {
 Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
 Route::get('/inicio', fn () => inertia('Dashboard'))->name('dashboard');
 Route::get('/fincas', [FincaController::class, 'index'])->name('fincas.index');
 Route::post('/fincas', [FincaController::class, 'store'])->name('fincas.store');
 Route::put('/fincas/{finca}', [FincaController::class, 'update'])->name('fincas.update');
 Route::post('/fincas/{finca}/usuarios/{user}', [FincaController::class, 'assignUser'])->name('fincas.users.assign');
 Route::get('/fincas/{finca}/potreros', [PotreroController::class, 'index'])->name('potreros.index');
 Route::post('/fincas/{finca}/potreros', [PotreroController::class, 'store'])->name('potreros.store');
 Route::get('/fincas/{finca}/animales', [AnimalController::class, 'index'])->name('animals.index');
 Route::post('/fincas/{finca}/animales', [AnimalController::class, 'store'])->name('animals.store');
 Route::post('/fincas/{finca}/animales/{animal}/trasladar', [AnimalController::class, 'transfer'])->name('animals.transfer');
});
