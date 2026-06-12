<?php

use App\Http\Controllers\ProfileManagement\GuestProfileController;
use App\Http\Controllers\ProfileManagement\OwnerProfileController;
use App\Http\Controllers\ProfileManagement\AdminProfileController;
use App\Http\Controllers\RoomManagement\RoomTypeController;
use App\Http\Controllers\RoomManagement\RoomController;
use App\Http\Controllers\ReservationManagement\ReservationController;
use App\Http\Controllers\ReservationManagement\MidtransWebhookController;
use App\Http\Controllers\GuestManagement\GuestController;
use App\Http\Controllers\AdminManagement\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Report\ReportController;

//enpoint report
Route::middleware('auth:web,admin')->group(function () {
    Route::get('/report', [ReportController::class, 'getreport'])->name('report');//tested
});

//EndpointGroup ProfileManagement ===========================
Route::middleware('auth')->group(function () {
    Route::get('/ownerprofile', [OwnerProfileController::class, 'getownerprofile'])->name('ownerprofile');//tested
    Route::patch('/ownerprofileupdate', [OwnerProfileController::class, 'updateownerprofile'])->name('ownerprofileupdate');//tested
    Route::post('/ownerprofiledelete', [OwnerProfileController::class, 'deleteownerprofile'])->name('ownerprofiledelete');//tested
    Route::patch('/ownerpasswordupdate', [OwnerProfileController::class, 'updateownerpassword'])->name('ownerpasswordupdate');//tested
});

Route::middleware('auth:admin')->group(function () {
    Route::get('/adminprofile', [AdminProfileController::class, 'getadminprofile'])->name('adminprofile');//tested
    Route::patch('/adminprofileupdate', [AdminProfileController::class, 'updateadminprofile'])->name('adminprofileupdate');//tested
    Route::post('/adminprofiledelete', [AdminProfileController::class, 'deleteadminprofile'])->name('adminprofiledelete');//tested
    Route::patch('/adminpasswordupdate', [AdminProfileController::class, 'updateadminpassword'])->name('adminpasswordupdate');//tested
});

Route::middleware('auth:guest')->group(function () {
    Route::get('/profile', [GuestProfileController::class, 'getguestprofile'])->name('profile');//tested
    Route::patch('/profileupdate', [GuestProfileController::class, 'updateguestprofile'])->name('profileupdate');//tested
    Route::post('/profiledelete', [GuestProfileController::class, 'deleteguestprofile'])->name('profiledelete');//tested
    Route::patch('/passwordupdate', [GuestProfileController::class, 'updateguestpassword'])->name('passwordupdate');//tested
});

//Endpoint Room Management ============================================
Route::middleware('guest')->group(function () {
    Route::get('/getallroomtypes', [RoomTypeController::class, 'GetAllRoomTypes'])->name('getallroomtypes');//tested

});

Route::middleware('auth:guest,admin')->group(function () {
    Route::get('/getrooms/{id}', [RoomController::class, 'GetRoomsByRoomType'])->name('getroomsbyroomtype');//tested
    Route::get('/getroomtype/{id}', [RoomTypeController::class, 'GetRoomTypeById'])->name('getroomtype');//tested
});

Route::middleware('auth:admin')->group(function () {
    Route::post('/createroomtype', [RoomTypeController::class, 'CreateRoomType'])->name('createroomtype');//tested
    Route::patch('/updateroomtype/{id}', [RoomTypeController::class, 'UpdateRoomType'])->name('updateroomtype');//tested
    Route::delete('/deleteroomtype/{id}', [RoomTypeController::class, 'DeleteRoomType'])->name('deleteroomtype');//tested

    Route::get('/getallrooms', [RoomController::class, 'GetAllRooms'])->name('getallrooms');//tested
    Route::get('/getroom/{id}', [RoomController::class, 'GetRoomById'])->name('getroom');//tested
    Route::post('/createroom', [RoomController::class, 'CreateRoom'])->name('createroom');//tested
    Route::patch('/updateroom/{id}', [RoomController::class, 'UpdateRoom'])->name('updateroom');//tested
    Route::delete('/deleteroom/{id}', [RoomController::class, 'DeleteRoom'])->name('deleteroom');//tested
});

//Endpoint ReservationManagement
Route::middleware('auth:guest')->group(function () {
    Route::get('/getreservation/{id}', [ReservationController::class, 'GetReservationById'])->name('getreservationbyid');//tested
});

Route::middleware('auth:guest')->group(function () {
    Route::get('/getreservationsbyguest', [ReservationController::class, 'GetReservationsByGuest'])->name('getreservationsbyguest');//tested
    Route::get('/getreservationsbyroom/{id}', [ReservationController::class, 'GetReservationsByRoom'])->name('getreservationsbyroom');//tested
    Route::post('/createreservation', [ReservationController::class, 'CreateReservation'])->name('createreservation');//tested
});

Route::middleware('auth:admin')->group(function () {
    Route::get('/getallreservations', [ReservationController::class, 'GetAllReservations'])->name('getallreservations');//tested
    Route::patch('/updatereservation/{id}', [ReservationController::class, 'UpdateReservation'])->name('updatereservation');//tested
});

//ischexkin fitur
Route::middleware('auth:guest')->group(function () {
    Route::patch('/updateIsCheckedIn/{id}', [ReservationController::class, 'UpdateIsCheckinStatus'])->name('UpdateIsCheckinStatus');
    Route::patch('/updateIsCompletedStatus/{id}', [ReservationController::class, 'UpdateIsCompletedStatus'])->name('UpdateIsCompletedStatus');
});

//Endpoint GuestManagement
Route::middleware('auth:admin')->group(function () {
    Route::get('/getallguests', [GuestController::class, 'GetAllGuests'])->name('getallguests');//tested
});

//Endpoint AdminManagement
Route::middleware('auth')->group(function () {
    Route::get('/getalladmins', [AdminController::class, 'GetAllAdmins'])->name('getalladmins');//tested
    Route::delete('/deleteadmin/{id}', [AdminController::class, 'DeleteAdmin'])->name('deleteadmin');//tested
});

//midtrans webhook
Route::post('/webhooks/midtrans', [MidtransWebhookController::class, 'handle']);



require __DIR__.'/authweb.php';
