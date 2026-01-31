<?php

namespace App\Services\Revenues;

use App\Repositories\CoinRepository;

class CheckService
{
  private $coinRepository;

  public function __construct(CoinRepository $coinRepository)
  {
    $this->coinRepository = $coinRepository;
  }

  public function handle($data)
  {
    return $this->coinRepository->getCoinByGameIdForDbPayment($data);
  }

  public function handle2()
  {
    return $this->coinRepository->getCoinForDbTKCM();
  }
}
