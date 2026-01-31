<?php

namespace App\Services\Admins;

use App\Repositories\AdminRepository;

class RegisterService
{
  private $adminRepository;

  public function __construct(AdminRepository $adminRepository)
  {
    $this->adminRepository = $adminRepository;
  }

  public function handle($data)
  {
    return $this->adminRepository->create($data);
  }
}
