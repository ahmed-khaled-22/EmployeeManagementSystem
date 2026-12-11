<?php

use App\Http\Controllers\Dashboard\CompanyController;
use App\Http\Controllers\Dashboard\DepartmentController;
use App\Http\Controllers\Dashboard\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->middleware('auth')->group( function() {

    Route::resource('companies', CompanyController::class);

    Route::resource('departments', DepartmentController::class);
    
    Route::resource('employees', EmployeeController::class);

});