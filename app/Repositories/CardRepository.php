<?php

namespace App\Repositories;

use App\Models\CardInfo_payment;
use App\Models\CardLog_payment;

class CardRepository
{
  public function getCardInfoBySerial($data)
  {
    return CardInfo_payment::where('seri', $data['serial'])->first();
  }

  public function getCardLogBySerial($data)
  {
    return CardLog_payment::where('seri', $data['serial'])->first();
  }

  public function getCardLogByUsername($data)
  {
    return CardLog_payment::where('username', $data['username'])
      ->whereBetween('created_at', [$data['from_date'] . ' 00:00:00', $data['to_date'] . ' 23:59:59'])
      ->orderBy('created_at', 'DESC')
      ->get();
  }
}
