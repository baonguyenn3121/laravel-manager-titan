<?php

namespace App\Services\Coins;

use App\Repositories\CoinRepository;

class UpdateService
{
  private $coinRepository;

  public function __construct(CoinRepository $coinRepository)
  {
    $this->coinRepository = $coinRepository;
  }

  public function handle($accountPayInfo, $data, $ip, $user)
  {
    return $this->coinRepository->updateCoinByUsernameForDbPayment($accountPayInfo, $data, $ip, $user);
  }

  public function handle2($tkcmInfo, $data, $ip, $user)
  {
    return $this->coinRepository->updateCoinByUsernameForDbTKCM($tkcmInfo, $data, $ip, $user);
  }
}
