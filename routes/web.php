<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

// Auth Routes
Route::get('/',      [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Super Admin
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
});

// Clinic Admin
Route::middleware(['auth', 'role:clinic_admin'])->prefix('clinic')->name('clinic.')->group(function () {
    Route::get('/dashboard', fn() => view('clinic-admin.dashboard'))->name('dashboard');
});

// Doctor
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', fn() => view('doctor.dashboard'))->name('dashboard');
});

// Lab Technician
Route::middleware(['auth', 'role:lab_technician'])->prefix('lab')->name('lab.')->group(function () {
    Route::get('/dashboard', fn() => view('lab.dashboard'))->name('dashboard');
});

// X-Ray Technician
Route::middleware(['auth', 'role:xray_technician'])->prefix('xray')->name('xray.')->group(function () {
    Route::get('/dashboard', fn() => view('xray.dashboard'))->name('dashboard');
});

// Manpower Agency
Route::middleware(['auth', 'role:manpower_agency'])->prefix('agency')->name('agency.')->group(function () {
    Route::get('/dashboard', fn() => view('agency.dashboard'))->name('dashboard');
});

// Patient
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', fn() => view('patient.dashboard'))->name('dashboard');
});