<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MasyarakatController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ResponseController;


Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/masyarakat', [MasyarakatController::class, 'index'])->name('admin.masyarakat.index');
    Route::post('/store', [MasyarakatController::class, 'store'])->name('admin.masyarakat.store');
    Route::get('/edit/{user}', [MasyarakatController::class, 'edit'])->name('admin.masyarakat.edit');
    Route::put('/update/{user}', [MasyarakatController::class, 'update'])->name('admin.masyarakat.update');
    Route::delete('/destroy/{user}', [MasyarakatController::class, 'destroy'])->name('admin.masyarakat.destroy');

    Route::get('/petugas', [PetugasController::class, 'index'])->name('admin.petugas.index');
    Route::post('/petugas/store', [PetugasController::class, 'store'])->name('admin.petugas.store');
    Route::get('/petugas/edit/{user}', [PetugasController::class, 'edit'])->name('admin.petugas.edit');
    Route::put('/petugas/update/{user}', [PetugasController::class, 'update'])->name('admin.petugas.update');
    Route::delete('/petugas/destroy/{user}', [PetugasController::class, 'destroy'])->name('admin.petugas.destroy');

    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/edit/{category}', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/update/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/destroy/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::post('/reports/store', [ReportController::class, 'store'])->name('admin.reports.store');
    Route::get('/reports/edit/{report}', [ReportController::class, 'edit'])->name('admin.reports.edit');
    Route::put('/reports/update/{report}', [ReportController::class, 'update'])->name('admin.reports.update');
    Route::delete('/reports/destroy/{report}', [ReportController::class, 'destroy'])->name('admin.reports.destroy');

    Route::get('/responses', [ResponseController::class, 'index'])->name('admin.responses.index');
    Route::post('/responses', [ResponseController::class, 'store'])->name('admin.responses.store');
});
