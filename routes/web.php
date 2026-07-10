<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;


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



Route::get('/', [EmployeeController::class, 'index'])
    ->name('employees.index');

Route::get('/upload', function () {
    return view('employee.upload');
})->name('employees.upload.form');

Route::post('/upload', [EmployeeController::class, 'upload'])
    ->name('employees.upload');

