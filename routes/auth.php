<?php

use App\Http\Controllers\Auth\AuthOwner;
use App\Http\Controllers\AuthAdmin\AuthAdmin;
use App\Http\Controllers\AuthGuest\AuthGuest;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

/**
* request body:
* header Content-Type: application/json or multipart/form-data
* parameter: name,email,,password,password_confirmation,device_name
*/

Route::middleware('guest')->group(function () {
    //guest for owner
    Route::post('registerowner', [AuthOwner::class, 'RegisterOwner'])->name('registerowner');//tested
    Route::post('loginowner', [AuthOwner::class, 'LoginOwner'])->name('loginowner');//tested
    //guest for admin
    Route::post('registeradmin', [AuthAdmin::class, 'RegisterAdmin']);//tested
    Route::post('loginadmin', [AuthAdmin::class, 'LoginAdmin']);//tested
    //guest for guest
    Route::post('register', [AuthGuest::class, 'RegisterGuest']);//tested
    Route::post('login', [AuthGuest::class, 'LoginGuest']);//tested

});

//logout owner
Route::middleware(['auth:sanctum', 'ability:role:owner'])->group(function () {
    Route::get('/testauth', function () {
        return response()->json(200);
    });//tested
    Route::post('logoutowner', [AuthOwner::class, 'LogoutOwner'])->name('logoutowner');//tested
});

//logout admin
Route::middleware(['auth:sanctum', 'ability:role:admin'])->group(function () {
    Route::get('/testauthadmin', function () {
        return response()->json(200);
    });//tetsted
    Route::post('logoutadmin', [AuthAdmin::class, 'LogoutAdmin'])->name('logoutadmin');//tested
});

//logout guest
Route::middleware(['auth:sanctum', 'ability:role:guest'])->group(function () {
    Route::get('/testauthguest', function () {
        return response()->json(200);
    });//tetsted
    Route::post('logout', [AuthGuest::class, 'LogoutGuest'])->name('logout');//tested
});


//not use=======================================
Route::middleware('guest')->group(function () {
    //less fundamental
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');//get forgotpassword view

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');//send link to reset password

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    //less fundamental
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
});


//admin autentication route
Route::middleware('guest')->group(function () {
    /*        
    Route::get('AskResetPasswordAdminLink', [PasswordAdminResetLinkController::class, 'create'])
        ->name('AskResetPasswordAdminLink');//request view

    Route::post('AskResetPasswordAdminLink', [PasswordAdminResetLinkController::class, 'AskResetPasswordAdminLink'])
        ->name('AskResetPasswordAdminLink');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
*/
});

Route::middleware('auth:admin')->group(function () {
/*
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
*/
});


//admin autentication route
Route::middleware('guest')->group(function () {
        /*
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
*/
});

Route::middleware('auth:guest')->group(function () {
/*
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
*/
});