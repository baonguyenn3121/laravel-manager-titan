<?php

namespace App\Services\Admins;

use App\Repositories\AdminRepository;
use Illuminate\Support\Str;


class ResetService
{
  private $adminRepository;

  public function __construct(AdminRepository $adminRepository)
  {
    $this->adminRepository = $adminRepository;
  }

  public function handle($data)
  {
    $result = $this->adminRepository->findUsername($data);
    if (!$result) {
      return ['error' => 'Username không tồn tại. Vui lòng kiểm tra lại!'];
    }
    $new_pass = Str::random(6);
    $this->adminRepository->updatePass($result, $new_pass);
    return $new_pass;
  }
}
