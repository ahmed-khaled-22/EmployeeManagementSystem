<?php

use App\Http\Controllers\Dashboard\CompanyController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->middleware('auth')->group( function() {

    Route::resource('companies', CompanyController::class);

});