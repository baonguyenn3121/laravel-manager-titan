<?php

namespace App\Services\Accounts;

use App\Repositories\AccountRepository;
use Illuminate\Support\Facades\Log;

class CheckService
{
  private $accountRepository;

  public function __construct(AccountRepository $accountRepository)
  {
    $this->accountRepository = $accountRepository;
  }

  public function handle($data)
  {
    return $this->accountRepository->getAccountByUsername($data);
  }

  public function handle2($id)
  {
    return $this->accountRepository->getAccountInfoById($id);
  }

  public function findByUsername($data)
  {
    return $this->accountRepository->getAllAccountByUsername($data);
  }

  public function findByEmail($data)
  {
    return $this->accountRepository->getAllAccountByEmail($data);
  }

  public function findByPhone($data)
  {
    return $this->accountRepository->getAllAccountByPhone($data);
  }

  public function findByCccd($data)
  {
    return $this->accountRepository->getAllAccountByCccd($data);
  }
}
