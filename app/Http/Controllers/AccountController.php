<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckAccountRequest;
use App\Http\Requests\CheckUpdateAccountRequest;
use App\Services\Accounts\CheckService;
use App\Services\Accounts\UpdateService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
  private $checkService;
  private $updateService;

  public function __construct(
    CheckService $checkService,
    UpdateService $updateService
  ) {
    $this->checkService = $checkService;
    $this->updateService = $updateService;
  }

  public function check()
  {
    return view('account.check');
  }

  public function checkAccount(Request $request)
  {
    $data = $request->all();
    if ($data['game'] == 'username') {
      $result = $this->checkService->findByUsername($request->all());
      if ($result->isEmpty()) {
        session()->flash('error', 'Username không tồn tại, vui lòng kiểm tra lại !');
        return redirect(route('check'));
      }
    } elseif ($data['game'] == 'email') {
      $result = $this->checkService->findByEmail($request->all());
      if ($result->isEmpty()) {
        session()->flash('error', 'Email không tồn tại, vui lòng kiểm tra lại !');
        return redirect(route('check'));
      }
    } elseif ($data['game'] == 'phone') {
      $result = $this->checkService->findByPhone($request->all());
      if ($result->isEmpty()) {
        session()->flash('error', 'Số điện thoại không tồn tại, vui lòng kiểm tra lại !');
        return redirect(route('check'));
      }
    } elseif ($data['game'] == 'cccd') {
      $result = $this->checkService->findByCccd($request->all());
      if ($result->isEmpty()) {
        session()->flash('error', 'CCCD không tồn tại, vui lòng kiểm tra lại !');
        return redirect(route('check'));
      }
      return view('account.info2', compact('result', 'data'));
    }
    return view('account.info', compact('result', 'data'));
  }

  // public function checkAccount(CheckAccountRequest $request)
  // {
  //   $result = $this->checkService->handle($request->all());
  //   if (!$result) {
  //     session()->flash('error', 'Username không tồn tại, vui lòng kiểm tra lại !');
  //     return redirect(route('check'));
  //   }
  //   $result2 = $this->checkService->handle2($result->id);
  //   if (!$result2) {
  //     session()->flash('error', 'Username không tồn tại, vui lòng kiểm tra lại !');
  //     return redirect(route('check'));
  //   }
  //   return view('account.info', compact('result', 'result2'));
  // }

  public function checkUpdate()
  {
    return view('account.update');
  }

  public function update(CheckAccountRequest $request)
  {
    $result = $this->checkService->handle($request->all());
    if (!$result) {
      session()->flash('error', 'Username không tồn tại, vui lòng kiểm tra lại !');
      return redirect(route('update'));
    }
    $result2 = $this->checkService->handle2($result->id);
    if (!$result2) {
      session()->flash('error', 'Username không tồn tại, vui lòng kiểm tra lại !');
      return redirect(route('update'));
    }
    return view('account.update_info', compact('result', 'result2'));
  }

  public function updateAccount(Request $request)
  {
    $user = Auth::user();
    $data = $request->all();
    $ip = $request->ip();
    $account = $this->checkService->handle($data);
    $accountInfo = $this->checkService->handle2($account->id);
    $result = $this->updateService->handle($account, $accountInfo, $data, $ip, $user);
    if (!$result) {
      session()->flash('error', 'Không có data mới nào được update cho tài khoản: ' . $account->loginName . ' !');
      return redirect(route('check_update'));
    }
    session()->flash('success', 'Update data thành công!');
    return redirect(route('check_update'));
  }
}
