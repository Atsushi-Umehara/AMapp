<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StampCorrectionRequestController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminAttendanceController;
use App\Http\Controllers\AdminStaffController;

/*
|--------------------------------------------------------------------------
| トップ
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('top');

Route::get('/home', function () {
    return redirect()->route('attendance.create');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| 管理者エリア
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->middleware('guest:admin')
        ->name('login');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('guest:admin')
        ->name('login.submit');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware('auth:admin')
        ->name('logout');

    Route::get('/', function () {
        return view('admin.top');
    })->middleware('auth:admin')->name('home');

    Route::get('/attendance/list', [AdminAttendanceController::class, 'list'])
        ->middleware('auth:admin')
        ->name('attendance.list');

    Route::get('/attendance/{id}', [AdminAttendanceController::class, 'detail'])
        ->middleware('auth:admin')
        ->name('attendance.detail');

    Route::patch('/attendance/{id}', [AdminAttendanceController::class, 'update'])
        ->middleware('auth:admin')
        ->name('attendance.update');

    Route::get('/staff/list', [AdminStaffController::class, 'list'])
        ->middleware('auth:admin')
        ->name('staff.list');

    Route::get('/attendance/staff/{id}', [AdminAttendanceController::class, 'staff'])
        ->middleware('auth:admin')
        ->name('attendance.staff');

    Route::get('/attendance/staff/{id}/csv', [AdminAttendanceController::class, 'exportCsv'])
        ->middleware('auth:admin')
        ->name('attendance.staff.csv');

    Route::get('/stamp_correction_request/approve/{id}', [StampCorrectionRequestController::class, 'approve'])
        ->middleware('auth:admin')
        ->name('stamp_correction_request.approve');

    Route::post('/stamp_correction_request/approve/{id}', [StampCorrectionRequestController::class, 'approveUpdate'])
        ->middleware('auth:admin')
        ->name('stamp_correction_request.approve.update');
});

/*
|--------------------------------------------------------------------------
| 共通：申請一覧（一般ユーザー / 管理者）
|--------------------------------------------------------------------------
| 同じURLを一般ユーザー・管理者で使うため、認証判定はController側で行う
*/
Route::get('/stamp_correction_request/list', [StampCorrectionRequestController::class, 'list'])
    ->name('stamp_correction_request.list');

/*
|--------------------------------------------------------------------------
| 一般ユーザーエリア
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/attendance', [AttendanceController::class, 'create'])
        ->name('attendance.create');

    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])
        ->name('attendance.clockIn');

    Route::post('/attendance/break-start', [AttendanceController::class, 'breakStart'])
        ->name('attendance.breakStart');

    Route::post('/attendance/break-end', [AttendanceController::class, 'breakEnd'])
        ->name('attendance.breakEnd');

    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])
        ->name('attendance.clockOut');

    Route::get('/attendance/list', [AttendanceController::class, 'list'])
        ->name('attendance.list');

    Route::get('/attendance/detail/{id}', [AttendanceController::class, 'detail'])
        ->name('attendance.detail');

    Route::post('/attendance/{id}/correction-request', [StampCorrectionRequestController::class, 'store'])
        ->name('stamp_correction_request.store');

    Route::get('/stamp_correction_request/{id}', [StampCorrectionRequestController::class, 'show'])
        ->name('stamp_correction_request.show');

    Route::get('/attendances', [AttendanceController::class, 'index'])
        ->name('attendances.index');

    Route::get('/attendances/{id}', [AttendanceController::class, 'show'])
        ->name('attendances.show');
});