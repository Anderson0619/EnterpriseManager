<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;

Route::get('/', [DashboardController::class, 'index']);
Route::get('/employees', [EmployeeController::class, 'index'])
    ->name('employees.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])
    ->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])
    ->name('employees.store');
