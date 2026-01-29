<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SigninController;
use App\Http\Controllers\SignupController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/signin', [SigninController::class, "index"])->name('signin');
Route::post('/validate', [SigninController::class, "validate"])->name('validate');

Route::get('/signup', [SignupController::class, "index"])->name('signup');
Route::post('/store', [SignupController::class, "store"])->name('store');

Route::get('/employees', [EmployeeController::class, 'index'])->name('employees');
Route::post('/employees', [EmployeeController::class, 'store'])->name('emp_store');
Route::get('/employees/{id}', [EmployeeController::class, 'show'])->whereNumber('id');
Route::put('/employees/{id}', [EmployeeController::class, 'update']);
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);

/* Custom Route */
Route::get('/employees/{gender}', [EmployeeController::class, 'employee_gender'])->whereIn('gender', ['male', 'female'])->name('employee_gender');

Route::get('/dashboard', function () {
    return view('components.dashboard');
})->name('dashboard');

Route::get('/employees/gender/{gender}', function ($gender) {
    return view('components.empgender', compact('gender'));
});
