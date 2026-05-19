<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TopupController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('members', MemberController::class);
    Route::resource('menus', MenuController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('topups', TopupController::class);
    Route::post('/rfid/scan', function(\Illuminate\Http\Request $request) {
        $member = \App\Models\Member::where('rfid_code', $request->uid)->first();
        if ($member) {
            return response()->json(['status' => 'valid', 'member' => $member]);
        }
        return response()->json(['status' => 'invalid']);
    })->name('rfid.scan');
});