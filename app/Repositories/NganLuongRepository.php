<?php

namespace App\Repositories;

use App\Models\NganLuong_payment;
use Carbon\Carbon;

class NganLuongRepository
{
  public function getNganLuongLogForDbPayment($data)
  {
    $fromDate = Carbon::parse($data['from_date'])->startOfDay();
    $toDate = Carbon::parse($data['to_date'])->endOfDay();
    return NganLuong_payment::with(['accountInfo:username,address']) // load bảng account_info
      ->where('status', 'OK')
      ->whereBetween('updated_at', [$fromDate, $toDate])
      ->orderBy('updated_at', 'asc')
      ->get();
  }

  public function getNganLuongLogByUsername($data)
  {
    return NganLuong_payment::where('username', $data['username'])
      ->whereBetween('created_at', [$data['from_date'] . ' 00:00:00', $data['to_date'] . ' 23:59:59'])
      ->orderBy('created_at', 'DESC')
      ->get();
  }
}
