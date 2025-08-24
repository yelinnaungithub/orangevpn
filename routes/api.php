<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AllGetApiController;
use App\Http\Controllers\BandwidthController;
use App\Http\Controllers\FCMTokenController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
  
/// Authentication Routes
Route::prefix('auth')->group(function () {
    Route::post('user/register', [UserController::class, 'register'])->name('user.register');
    Route::post('user/login', [UserController::class, 'login'])->name('user.login');
    Route::post('forgot-password', [UserController::class, 'sendResetLink'])->name('forgot.password');
    Route::post('reset-password', [UserController::class, 'resetPassword'])->name('password.reset');
    Route::post('admin/login', [AdminController::class, 'login'])->name('admin.login');
});

Route::get('server/list', [ServerController::class, 'index'])->name('admin.servers.list');
Route::get('server/list/free', [ServerController::class, 'freeServer']);


/* V2ray */
Route::get('v2ray/list', [AllGetApiController::class, 'v2ray']);
Route::get('v2ray/list/free', [AllGetApiController::class, 'freeV2ray']);

/* OpenVpn */
Route::get('openvpn/list', [AllGetApiController::class, 'openvpn']);
Route::get('openvpn/list/free', [AllGetApiController::class, 'freeOpenvpn']);


/* Wireguard */
Route::get('wireguard/list', [AllGetApiController::class, 'wireguard']);
Route::get('wireguard/list/free', [AllGetApiController::class, 'freeWireguard']);

/* Ikev2 */
Route::get('ikev/list', [AllGetApiController::class, 'ikev']);
Route::get('ikev/list/free', [AllGetApiController::class, 'freeIkev2']);

/* SSTP */
Route::get('sstp/list', [AllGetApiController::class, 'sstp']);
Route::get('sstp/list/free', [AllGetApiController::class, 'freeSstp']);



Route::post('server/stat', [ServerController::class, 'stat'])->name('admin.servers.stat');
Route::get('v2/servers', [ServerController::class, 'list'])->name('api.v2.servers.list');
Route::get('setting', function () {
    return response()->json([
        'status' => 0,
        'data' => [
            'admob' => [
                'status' => true,
            ],
        ],
    ]);
})->name('app.setting');

Route::get('app-setting', [AllGetApiController::class, 'setting']);
/* Admob */
Route::get('admob/list', [AllGetApiController::class, 'admob']);
// User API Routes
Route::prefix('user')->middleware(['auth:api_users'])->group(function () {
    Route::get('show-profile', [UserController::class, 'showProfile'])->name('user.showProfile');
    Route::get('profile/{id}', [UserController::class, 'show'])->name('user.profile');
    //Route::get('server/list', [ServerController::class, 'index'])->name('admin.servers.list');
    Route::post('update/{id}', [UserController::class, 'update'])->name('user.update');
    Route::post('change-password', [UserController::class, 'changePassword'])->name('user.changePassword');
    Route::post('logout', [UserController::class, 'logout'])->name('user.logout');
    Route::post('/subscription', [UserController::class, 'orderStore'])->name('user.order');
    Route::post('/subscription/cancel', [UserController::class, 'orderCancel']);
    Route::post('/subscription/cancel/expire-date', [UserController::class, 'orderCancelExpireDate']);
    Route::get('server/list/premium', [ServerController::class, 'premiumServerUser']);
    Route::get('v2ray/list/premium', [AllGetApiController::class, 'premiumV2ray']);
    Route::get('openvpn/list/premium', [AllGetApiController::class, 'premiumOpenvpn']);
    Route::get('wireguard/list/premium', [AllGetApiController::class, 'premiumWireguard']);
    Route::get('ikev/list/premium', [AllGetApiController::class, 'premiumIkev2']);
    Route::get('sstp/list/premium', [AllGetApiController::class, 'premiumSstp']);
  


    /* Bandwidth */
    Route::post('/bandwidth', [BandwidthController::class, 'store']);
    Route::get('/status', [UserController::class, 'userStatus']);

});

// Admin API Routes
Route::prefix('admin')->middleware(['auth:api_admin'])->group(function () {
    Route::post('change-password', [AdminController::class, 'changePassword'])->name('admin.changePassword');
    Route::post('update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::post('user/register', [UserController::class, 'register'])->name('user.register');
    Route::get('user-list', [UserController::class, 'index'])->name('admin.userList');
    Route::get('user-profile/{id}', [UserController::class, 'show'])->name('admin.userProfile');
    Route::get('profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('user-update/{id}', [UserController::class, 'update'])->name('admin.userUpdate');
    Route::post('user-delete/{id}', [UserController::class, 'destroy'])->name('admin.userDelete');
    Route::post('logout', [AdminController::class, 'logout'])->name('admin.logout');

    // Server Routes Group
    Route::prefix('servers')->group(function () {
        Route::post('add', [ServerController::class, 'store']);
        Route::post('update/{id}', [ServerController::class, 'update']);
        Route::post('delete/{id}', [ServerController::class, 'destroy']);
        Route::get('list', [ServerController::class, 'index']);
        Route::get('show/{id}', [ServerController::class, 'show']);
    });  
});
