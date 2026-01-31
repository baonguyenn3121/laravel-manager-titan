<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\CoinController;
use App\Http\Controllers\NganLuongController;
use App\Http\Controllers\RevenueController;
use Illuminate\Support\Facades\Auth;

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

Route::get('/', function () {
  if (Auth::guard('admin')->check()) {
    return redirect()->route('admin_home');
  } elseif (Auth::check()) {
    return redirect()->route('home');
  } else {
    return redirect()->route('login');
  }
});

Route::get('login', [AuthController::class, 'login'])->name('login')->middleware('loggedIn');
Route::post('login', [AuthController::class, 'loginUser'])->name('login_user');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('reset', [AuthController::class, 'reset'])->name('reset')->middleware('loggedIn');
Route::post('reset', [AuthController::class, 'resetPass'])->name('reset_pass');

// Route::get('admin-register', [AuthController::class, 'signup'])->name('signup')->middleware('adminLoggedIn');
// Route::post('admin-register', [AuthController::class, 'registerAdmin'])->name('register_admin');

Route::get('admin-login', [AuthController::class, 'signin'])->name('signin')->middleware('adminLoggedIn');
Route::post('admin-login', [AuthController::class, 'loginAdmin'])->name('login_admin');

// Route::get('admin-reset', [AuthController::class, 'adminReset'])->name('reset_admin');
// Route::post('admin-reset', [AuthController::class, 'adminResetPass'])->name('reset_pass_admin');

Route::get('admin-logout', [AuthController::class, 'signout'])->name('signout');

Route::prefix('admin')->middleware(['adminNotLoggedIn'])->group(function () {
  Route::get('home', function () {
    return view('admin.home.index');
  })->name('admin_home');
  Route::get('users', [UserController::class, 'index'])->name('admin_users_index');
  Route::get('users/create', [UserController::class, 'show'])->name('admin_users_show');
  Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('admin_users_edit');
  Route::put('users/{user}', [UserController::class, 'update'])->name('admin_users_update');
  Route::post('users/create', [UserController::class, 'create'])->name('admin_users_create');
  Route::post('users/{user}/lock', [UserController::class, 'lock'])->name('admin_users_lock');
  Route::get('users/unlock', [UserController::class, 'display'])->name('admin_users_display');
  Route::post('users/{user}/unlock', [UserController::class, 'unlock'])->name('admin_users_unlock');
  Route::get('users/update-account-log', [UserController::class, 'getUpdateAccountLogs'])->name('admin_users_update_account_log');
  Route::get('users/add-coin-log', [UserController::class, 'getAddCoinLogs'])->name('admin_users_add_coin_log');
});

Route::middleware(['notLoggedIn', 'checkActive'])->group(function () {

  Route::get('check-account', [AccountController::class, 'check'])->name('check')->middleware('permission:check_account_info');
  Route::post('check-account', [AccountController::class, 'checkAccount'])->name('check_account');
  Route::get('check-update-account', [AccountController::class, 'checkUpdate'])->name('check_update')->middleware('permission:update_account_info');
  Route::post('check-update-account', [AccountController::class, 'update'])->name('update');
  Route::post('update-account', [AccountController::class, 'updateAccount'])->name('update_account');

  Route::get('check-serial', [CardController::class, 'check'])->name('check_serial_info')->middleware('permission:check_card_info');
  Route::post('check-serial', [CardController::class, 'checkSerial'])->name('check_serial');

  Route::get('check-account-coin', [CoinController::class, 'check'])->name('check_account_coin_info')->middleware('permission:check_coin_info');
  Route::post('check-account-coin', [CoinController::class, 'checkAccountCoin'])->name('check_account_coin');
  Route::get('add-account-coin', [CoinController::class, 'create'])->name('create_account_coin')->middleware('permission:add_coin');
  Route::post('add-account-coin', [CoinController::class, 'createAccountCoin'])->name('add_account_coin');

  Route::get('check-revenue', [RevenueController::class, 'check'])->name('check_revenue_info')->middleware('permission:check_revenue');
  Route::post('check-revenue', [RevenueController::class, 'checkRevenue'])->name('check_revenue');

  Route::get('check-log-ngan-luong', [NganLuongController::class, 'check'])->name('check_log_ngan_luong_info')->middleware('permission:check_nganluong_log');
  Route::post('check-log-ngan-luong', [NganLuongController::class, 'checkLogNganLuong'])->name('check_log_ngan_luong');

  Route::get('check-card-recharge-history', [CardController::class, 'checkCard'])->name('check_card_recharge_history_info')->middleware('permission:check_card_recharge_history');
  Route::post('check-card-recharge-history', [CardController::class, 'checkCardRechargeHistory'])->name('check_card_recharge_history');

  Route::get('check-ngan-luong-recharge-history', [NganLuongController::class, 'checkNganLuong'])->name('check_ngan_luong_recharge_history_info')->middleware('permission:check_nganluong_recharge_history');
  Route::post('check-ngan-luong-recharge-history', [NganLuongController::class, 'checkNganLuongRechargeHistory'])->name('check_ngan_luong_recharge_history');

  Route::get('home', function () {
    return view('home.index');
  })->name('home');
});
