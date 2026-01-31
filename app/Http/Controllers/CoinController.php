<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddAccountCoinRequest;
use App\Http\Requests\CheckAccountRequest;
use App\Services\Coins\CheckService;
use App\Services\Coins\UpdateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoinController extends Controller
{
  private $checkService;
  private $updateService;

  public function __construct(
    CheckService $checkService,
    UpdateService $updateService,
  ) {
    $this->checkService = $checkService;
    $this->updateService = $updateService;
  }

  public function check()
  {
    return view('coin.check');
  }

  public function checkAccountCoin(CheckAccountRequest $request)
  {
    $accountPayInfo = $this->checkService->handle($request->all());
    // if (!$accountPayInfo) {
    //   session()->flash('error', 'Username không tồn tại trong bảng account_pay_infos của DB payment, vui lòng kiểm tra lại !');
    //   return redirect(route('check_account_coin_info'));
    // }
    $tkcmInfo = $this->checkService->handle2($request->all());
    // if (!$tkcmInfo) {
    //   session()->flash('error', 'Username không tồn tại trong bảng account của game TKCM, vui lòng kiểm tra lại !');
    //   return redirect(route('check_account_coin_info'));
    // }
    $totalAmountForTableCardLog = $this->checkService->handle3($request->all());
    // if (!$totalAmountForTableCardLog) {
    //   session()->flash('error', 'Username không tồn tại trong bảng e_p_g_card_logs của DB payment, vui lòng kiểm tra lại !');
    //   return redirect(route('check_account_coin_info'));
    // }
    $totalAmountForTableNganLuong = $this->checkService->handle4($request->all());
    // if (!$totalAmountForTableNganLuong) {
    //   session()->flash('error', 'Username không tồn tại hoặc chưa có giao dịch nào thanh toán thành công qua Ngân Lượng, vui lòng kiểm tra lại !');
    //   return redirect(route('check_account_coin_info'));
    // }
    $totalAmount = $totalAmountForTableCardLog + $totalAmountForTableNganLuong;
    $transferCoin = $this->checkService->handle5($request->all());
    // if (!$transferCoin) {
    //   session()->flash('error', 'Username không tồn tại trong bảng transfer_coin_logs của DB payment, vui lòng kiểm tra lại !');
    //   return redirect(route('check_account_coin_info'));
    // }
    return view('coin.info', compact('accountPayInfo', 'tkcmInfo', 'totalAmountForTableCardLog', 'totalAmountForTableNganLuong', 'totalAmount', 'transferCoin'));
  }

  public function create()
  {
    return view('coin.create');
  }

  public function createAccountCoin(AddAccountCoinRequest $request)
  {
    $user = Auth::user();
    $data = $request->all();
    $ip = $request->ip();
    if ($data['game'] == "0") {
      $accountPayInfo = $this->checkService->handle($data);
      if (!$accountPayInfo) {
        session()->flash('error', 'Username không tồn tại db payment, vui lòng kiểm tra lại !');
        return redirect(route('create_account_coin'));
      }
    } else {
      $tkcmInfo = $this->checkService->handle2($data);
      if (!$tkcmInfo) {
        session()->flash('error', 'Username không tồn tại trong game TKCM, vui lòng kiểm tra lại !');
        return redirect(route('create_account_coin'));
      }
    }
    if ($data['game'] == "0") {
      $data['game_name'] = "TP Coin";
      $this->updateService->handle($accountPayInfo, $data, $ip, $user);
    } else {
      $data['game_name'] = "Tình Kiếm Chi Mộng";
      $this->updateService->handle2($tkcmInfo, $data, $ip, $user);
    }
    session()->flash('success', 'Add Coin ' . $data['game_name'] . ' cho tài khoản ' . $data['username'] . ' thành công !');
    return redirect(route('create_account_coin'));
  }
}
