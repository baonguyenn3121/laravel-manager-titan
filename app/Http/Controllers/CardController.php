<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckRechargeHistoryRequest;
use App\Http\Requests\CheckSerialRequest;
use App\Services\Cards\CheckService;
use Illuminate\Http\Request;

class CardController extends Controller
{
  private $checkService;

  public function __construct(
    CheckService $checkService,
  ) {
    $this->checkService = $checkService;
  }

  public function check()
  {
    return view('card.check');
  }

  public function checkSerial(CheckSerialRequest $request)
  {
    $result = $this->checkService->handle($request->all());
    if (!$result) {
      session()->flash('error', 'Serial không tồn tại, vui lòng kiểm tra lại !');
      return redirect(route('check_serial_info'));
    }
    if ($result->status == 'un_used') {
      return view('card.info', compact('result'));
    }
    $result2 = $this->checkService->handle2($request->all());
    return view('card.used_info', compact('result', 'result2'));
  }

  public function checkCard()
  {
    return view('card.recharge');
  }

  public function checkCardRechargeHistory(CheckRechargeHistoryRequest $request)
  {
    $data = $request->all();
    $cardLog = $this->checkService->checkCardRechargeHistoryByUsername($data);
    if ($cardLog->isEmpty()) {
      session()->flash('error', 'Tài khoản ' . $data['username'] . ' không có lịch sử nạp thẻ từ ' . $data['from_date'] . ' đến ' . $data['to_date'] . ', vui lòng kiểm tra lại !');
      return redirect(route('check_card_recharge_history_info'));
    }
    return view('card.recharge_history', compact('cardLog', 'data'));
  }
}
