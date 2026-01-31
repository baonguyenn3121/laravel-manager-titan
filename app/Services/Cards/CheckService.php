<?php

namespace App\Services\Cards;

use App\Repositories\CardRepository;

class CheckService
{
  private $cardRepository;

  public function __construct(CardRepository $cardRepository)
  {
    $this->cardRepository = $cardRepository;
  }

  public function handle($data)
  {
    return $this->cardRepository->getCardInfoBySerial($data);
  }

  public function handle2($data)
  {
    return $this->cardRepository->getCardLogBySerial($data);
  }

  public function checkCardRechargeHistoryByUsername($data)
  {
    return $this->cardRepository->getCardLogByUsername($data);
  }
}
