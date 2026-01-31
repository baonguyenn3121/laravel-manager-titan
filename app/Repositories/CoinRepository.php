<?php

namespace App\Repositories;

use App\Models\AccountPayInfo_payment;
use App\Models\AddAccountCoinLog;
use App\Models\CardLog_payment;
use App\Models\NganLuong_payment;
use App\Models\TKCM;
use App\Models\TransferCoinLog_payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CoinRepository
{
  public function getCoinInfoByUsername($data)
  {
    return AccountPayInfo_payment::where('username', $data['username'])->first();
  }

  public function getCoinInfoByUsernameForDbTKCM($data)
  {
    return TKCM::where('username', $data['username'])->first();
  }

  public function getTotalAmountByUsernameForDbCardLog($data)
  {
    return CardLog_payment::where('username', $data['username'])->sum('amount');
  }

  public function getTotalAmountByUsernameForDbNganLuong($data)
  {
    return NganLuong_payment::where('username', $data['username'])->where('status', 'OK')->sum('total_amount');
  }

  public function getTransferCoinByUsernameForDbPayment($data)
  {
    return TransferCoinLog_payment::where('username', $data['username'])->where('game_id', '1')->sum('coin_transfer');
  }

  public function updateCoinByUsernameForDbPayment($accountPayInfo, $data, $ip, $user)
  {
    $transactionSuccess = false;
    $oldCoin = $accountPayInfo->now_coin;
    $newCoin = $oldCoin + $data['coin'];
    $oldAllCoin = $accountPayInfo->all_coin;
    $newAllCoin = $oldAllCoin + $data['coin'];

    DB::beginTransaction();
    try {
      AccountPayInfo_payment::where('username', $data['username'])
        ->update([
          'now_coin' => $newCoin,
          'all_coin' => $newAllCoin
        ]);

      AddAccountCoinLog::create([
        'username' => $accountPayInfo->username,
        'game_id' => $data['game'],
        'game_name' => $data['game_name'],
        'old_coin' => $oldCoin,
        'new_coin' => $newCoin,
        'old_all_coin' => $oldAllCoin,
        'new_all_coin' => $newAllCoin,
        'created_by' => $user->username,
        'ip' => $ip,
      ]);
      DB::commit();
      $transactionSuccess = true;
    } catch (\Exception $e) {
      DB::rollBack();
      Log::error($e->getMessage());
      $transactionSuccess = false;
    }
    return $transactionSuccess;
  }

  public function updateCoinByUsernameForDbTKCM($tkcmInfo, $data, $ip, $user)
  {
    $transactionSuccess = false;
    $oldCoin = $tkcmInfo->coin;
    $newCoin = $oldCoin + $data['coin'];
    DB::beginTransaction();
    try {
      TKCM::where('username', $data['username'])
        ->update([
          'coin' => $newCoin,
        ]);
      AddAccountCoinLog::create([
        'username' => $tkcmInfo->username,
        'game_id' => $data['game'],
        'game_name' => $data['game_name'],
        'old_coin' => $oldCoin,
        'new_coin' => $newCoin,
        'created_by' => $user->username,
        'ip' => $ip,
      ]);
      DB::commit();
      $transactionSuccess = true;
    } catch (\Exception $e) {
      DB::rollBack();
      Log::error($e->getMessage());
      $transactionSuccess = false;
    }
    return $transactionSuccess;
  }

  public function getCoinByGameIdForDbPayment($data)
  {
    $fromDate = Carbon::parse($data['from_date'])->startOfDay();
    $toDate = Carbon::parse($data['to_date'])->endOfDay();
    $query = TransferCoinLog_payment::where('game_id', $data['game'])
      ->whereBetween('created_at', [$fromDate, $toDate]);

    $totalCoin = $query->sum('coin_transfer');
    $gameName = $query->value('game_name');

    return [
      'total_coin' => $totalCoin,
      'game_name' => $gameName,
    ];
  }

  public function getCoinForDbTKCM()
  {
    return TKCM::get()->sum('coin');
  }
}
