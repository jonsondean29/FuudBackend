<?php

use App\Http\Controllers\AdminPanelMainpage;
use App\Http\Controllers\AuthenticationController;
use App\Http\Middleware\SanitizeInput;
use Illuminate\Support\Facades\Route;


// *================Login and Authentication ========================

Route::get('/', [AuthenticationController::class ,'authLoginPage'])->name('customer.login_page')->middleware(SanitizeInput::class);
Route::get('customer-new-register', [AuthenticationController::class ,'authRegistrationPage'])->name('customer.new_registration')->middleware(SanitizeInput::class);
Route::post('register-customer-data', [AuthenticationController::class ,'registerCustomerData'])->name('customer.register_data')->middleware(SanitizeInput::class);
Route::get('registration-otp', [AuthenticationController::class ,'customerOtpVerification'])->name('customer.registration_otp')->middleware(SanitizeInput::class);
Route::post('verify-registration-otp', [AuthenticationController::class ,'verifyRegistrationOtp'])->name('customer.verify_registration_otp')->middleware(SanitizeInput::class);
Route::post('login-with-credentails', [AuthenticationController::class ,'loginWithCredentails'])->name('customer.login_with_credentails')->middleware(SanitizeInput::class);
Route::get('logout-session', [AuthenticationController::class ,'logoutSession'])->name('customer.login_out_session')->middleware(SanitizeInput::class);

// *================ Login and Authentication End Here ==================

// *================Admin Panel Main Page ========================
Route::get('fuud-admin-panel', [AdminPanelMainpage::class ,'admiPanelMainPage'])->name('customer.admin_panel')->middleware(SanitizeInput::class);

// *================Admin Panel Main Page End Here==================