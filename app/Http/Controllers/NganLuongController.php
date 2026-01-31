<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckLogNganLuongRequest;
use App\Http\Requests\CheckRechargeHistoryRequest;
use App\Services\NganLuong\CheckService;
use Illuminate\Http\Request;

class NganLuongController extends Controller
{
  private $checkService;

  public function __construct(
    CheckService $checkService,
  ) {
    $this->checkService = $checkService;
  }

  public function check()
  {
    return view('nganluong.check');
  }

  public function checkLogNganLuong(CheckLogNganLuongRequest $request)
  {
    $data = $request->all();
    $nganLuongPayment = $this->checkService->handle($data);
    // dd($nganLuongPayment);
    return view('nganluong.info', compact('nganLuongPayment', 'data'));
  }

  public function checkNganLuong()
  {
    return view('nganluong.recharge');
  }

  public function checkNganLuongRechargeHistory(CheckRechargeHistoryRequest $request)
  {
    $data = $request->all();
    $cardLog = $this->checkService->checkNganLuongRechargeHistoryByUsername($data);
    if ($cardLog->isEmpty()) {
      session()->flash('error', 'Tài khoản ' . $data['username'] . ' không có lịch sử nạp qua Ngân Lượng từ ' . $data['from_date'] . ' đến ' . $data['to_date'] . ', vui lòng kiểm tra lại !');
      return redirect(route('check_ngan_luong_recharge_history_info'));
    }
    return view('nganluong.recharge_history', compact('cardLog', 'data'));
  }
}
