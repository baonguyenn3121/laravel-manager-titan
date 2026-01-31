<?php

namespace App\Services\Coins;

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
    return $this->coinRepository->getCoinInfoByUsername($data);
  }

  public function handle2($data)
  {
    return $this->coinRepository->getCoinInfoByUsernameForDbTKCM($data);
  }

  public function handle3($data)
  {
    return $this->coinRepository->getTotalAmountByUsernameForDbCardLog($data);
  }

  public function handle4($data)
  {
    return $this->coinRepository->getTotalAmountByUsernameForDbNganLuong($data);
  }

  public function handle5($data)
  {
    return $this->coinRepository->getTransferCoinByUsernameForDbPayment($data);
  }
}
