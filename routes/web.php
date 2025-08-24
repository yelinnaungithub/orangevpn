<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdmobController;
use App\Http\Controllers\Admin\AppSettingController;
use App\Http\Controllers\Admin\DashBoardController;
use App\Http\Controllers\Admin\IkevController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OpenvpnController;
use App\Http\Controllers\Admin\ServerController;
use App\Http\Controllers\Admin\SstpController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\V2rayController;
use App\Http\Controllers\Admin\WireguardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
require __DIR__ . '/channels.php';

Route::view('/admin/notify', 'admin.notify');
Route::post('/admin/send-notification', [NotificationController::class, 'send'])->name('admin.send.notification');

Route::get('/', function () {
    return view('login');
});
Route::post('admin/login', [AdminController::class, 'login'])->name('admin.login');

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('dashboard', [DashBoardController::class, 'index'])->name('admin.dashboard');
    Route::get('profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('change-password', [AdminController::class, 'changePassword'])->name('admin.changePassword');
    Route::post('update', [AdminController::class, 'update'])->name('admin.update');
    Route::get('user-list', [UserController::class, 'index'])->name('admin.userList');
    Route::get('user-profile/{id}', [UserController::class, 'show'])->name('admin.userProfile');
    Route::post('user-update/{id}', [UserController::class, 'update'])->name('admin.userUpdate');
    Route::any('user-delete/{id}', [UserController::class, 'destroy'])->name('user.destroy');
    // Route::post('logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::match(['get', 'post'], 'admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::get('users', [DashBoardController::class, 'users'])->name('all.users');
    Route::post('user', [UserController::class, 'register'])->name('admin.user.add');
    Route::post('user/{id}', [UserController::class, 'registerUpdate'])->name('admin.user.update');
    Route::post('add', [ServerController::class, 'store'])->name('admin.servers.add');
    Route::any('update/{id}', [ServerController::class, 'update'])->name('admin.servers.update');
    Route::any('delete/{id}', [ServerController::class, 'destroy'])->name('admin.servers.delete');
    Route::get('servers', [ServerController::class, 'index'])->name('admin.servers.list');
    
    /* V2ray */
    Route::post('v2ray/add', [V2rayController::class, 'store'])->name('admin.v2ray.add');
    Route::put('v2ray/update/{id}', [V2rayController::class, 'update'])->name('admin.v2ray.update');
    Route::get('v2ray/delete/{id}', [V2rayController::class, 'destroy'])->name('admin.v2ray.delete');
    Route::get('v2ray/list', [V2rayController::class, 'index'])->name('admin.v2ray.list');
    Route::post('v2ray/status/{id}', [V2rayController::class, 'status'])->name('admin.v2ray.status');

    /* OpenVpn */
    Route::post('openvpn/add', [OpenvpnController::class, 'store'])->name('admin.openvpn.add');
    Route::put('openvpn/update/{id}', [OpenvpnController::class, 'update'])->name('admin.openvpn.update');
    Route::get('openvpn/delete/{id}', [OpenvpnController::class, 'destroy'])->name('admin.openvpn.delete');
    Route::get('openvpn/list', [OpenvpnController::class, 'index'])->name('admin.openvpn.list');
    Route::post('openvpn/status/{id}', [OpenvpnController::class, 'status'])->name('admin.openvpn.status');

    /* Wireguard */
    Route::post('wireguard/add', [WireguardController::class, 'store'])->name('admin.wireguard.add');
    Route::put('wireguard/update/{id}', [WireguardController::class, 'update'])->name('admin.wireguard.update');
    Route::get('wireguard/delete/{id}', [WireguardController::class, 'destroy'])->name('admin.wireguard.delete');
    Route::get('wireguard/list', [WireguardController::class, 'index'])->name('admin.wireguard.list');
    Route::post('wireguard/status/{id}', [WireguardController::class, 'status'])->name('admin.wireguard.status');

    /* Ikev2 */
    Route::post('ikev/add', [IkevController::class, 'store'])->name('admin.ikev.add');
    Route::put('ikev/update/{id}', [IkevController::class, 'update'])->name('admin.ikev.update');
    Route::get('ikev/delete/{id}', [IkevController::class, 'destroy'])->name('admin.ikev.delete');
    Route::get('ikev/list', [IkevController::class, 'index'])->name('admin.ikev.list');
    Route::post('ikev/status/{id}', [IkevController::class, 'status'])->name('admin.ikev.status');

    /* SSTP */
    Route::post('sstp/add', [SstpController::class, 'store'])->name('admin.sstp.add');
    Route::put('sstp/update/{id}', [SstpController::class, 'update'])->name('admin.sstp.update');
    Route::get('sstp/delete/{id}', [SstpController::class, 'destroy'])->name('admin.sstp.delete');
    Route::get('sstp/list', [SstpController::class, 'index'])->name('admin.sstp.list');
    Route::post('sstp/status/{id}', [SstpController::class, 'status'])->name('admin.sstp.status');

    /* Admob */
    Route::post('admob/add', [AdmobController::class, 'store'])->name('admin.admob.add');
    Route::put('admob/update/{id}', [AdmobController::class, 'update'])->name('admin.admob.update');
    Route::get('admob/delete/{id}', [AdmobController::class, 'destroy'])->name('admin.admob.delete');
    Route::get('admob/list', [AdmobController::class, 'index'])->name('admin.admob.list');
    Route::post('admob/status/{id}', [AdmobController::class, 'status'])->name('admin.admob.status');

    Route::post('settings/update', [AppSettingController::class, 'update'])->name('settings.update');
    Route::get('/settings', function () {
        return view('admin.settings');
    })->name('settings');

    Route::get('subscriptions', [UserController::class, 'order'])->name('admin.orders');
    Route::get('subscriptions/{id}', [UserController::class, 'orderCancel'])->name('admin.orders.cancel');
    Route::put('subscriptions/{id}', [UserController::class, 'orderUpdate'])->name('admin.orders.update');

    




    /* Push Notification */
    Route::get('notifications', [NotificationController::class, 'index'])->name('admin.notifications'); 
    Route::post('/admin/send-notification', [NotificationController::class, 'send'])->name('admin.send.notification');

    Route::post('user/status/{id}', [UserController::class, 'userStatus'])->name('admin.users.status');
});

