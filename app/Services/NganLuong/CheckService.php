<?php

namespace App\Services\NganLuong;

use App\Repositories\NganLuongRepository;

class CheckService
{
  private $nganLuongRepository;

  public function __construct(NganLuongRepository $nganLuongRepository)
  {
    $this->nganLuongRepository = $nganLuongRepository;
  }

  public function handle($data)
  {
    return $this->nganLuongRepository->getNganLuongLogForDbPayment($data);
  }

  public function checkNganLuongRechargeHistoryByUsername($data)
  {
    return $this->nganLuongRepository->getNganLuongLogByUsername($data);
  }
}
