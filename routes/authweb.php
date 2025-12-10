<?php

use App\Http\Controllers\Auth\AuthOwnerStatefull;
use App\Http\Controllers\AuthAdmin\AuthAdminStatefull;
use App\Http\Controllers\AuthGuest\AuthGuestStatefull;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    //guest for owner
    Route::post('registerowner', [AuthOwnerStatefull::class, 'RegisterOwner'])->name('registerowner');
    Route::post('loginowner', [AuthOwnerStatefull::class, 'LoginOwner'])->name('loginowner');

    //guest for admin
    Route::post('loginadmin', [AuthAdminStatefull::class, 'LoginAdmin']);
    
	//guest for guest
    Route::post('register', [AuthGuestStatefull::class, 'RegisterGuest']);
    Route::post('login', [AuthGuestStatefull::class, 'LoginGuest']);

});

//logout owner
Route::middleware('auth')->group(function () {
    Route::post('logoutowner', [AuthOwnerStatefull::class, 'LogoutOwner'])->name('logoutowner');
    Route::post('registeradmin', [AuthAdminStatefull::class, 'RegisterAdmin']);
});

//logout admin
Route::middleware('auth:admin')->group(function () {
    Route::post('logoutadmin', [AuthAdminStatefull::class, 'LogoutAdmin'])->name('logoutadmin');
});

//logout guest
Route::middleware('auth:guest')->group(function () {
    Route::post('logout', [AuthGuestStatefull::class, 'LogoutGuest'])->name('logout');
});