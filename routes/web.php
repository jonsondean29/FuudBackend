<?php

use App\Http\Controllers\AuthenticationController;
use Illuminate\Support\Facades\Route;


// * ================Login and Authentication ==================

Route::get('/', [AuthenticationController::class ,'auth_login_page']);
Route::get('customer-new-register', [AuthenticationController::class ,'auth_signup_page']);

// * ================Login and Authentication End Here==================