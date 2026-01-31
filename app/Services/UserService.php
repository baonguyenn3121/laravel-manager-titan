<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Str;

class UserService
{
  private $userRepository;
  public function __construct(UserRepository $userRepository)
  {
    $this->userRepository = $userRepository;
  }

  public function getAllUsers()
  {
    return $this->userRepository->getAllUsers();
  }

  public function getAllPermissions()
  {
    return $this->userRepository->getAllPermissions();
  }

  public function updateUserPermissions($user, $permissions)
  {
    $this->userRepository->syncPermissions($user, $permissions);
  }

  public function getPermissionLabelMap()
  {
    return [
      'check_account_info' => 'Check thông tin tài khoản',
      'update_account_info' => 'Update thông tin tài khoản',
      'check_card_info' => 'Check thông tin thẻ',
      'check_coin_info' => 'Check thông tin Coin tài khoản',
      'add_coin' => 'Add Coin tài khoản',
      'check_revenue' => 'Check Doanh thu',
      'check_nganluong_log' => 'Check Log Ngân Lượng',
      'check_card_recharge_history' => 'Check Lịch sử nạp thẻ',
      'check_nganluong_recharge_history' => 'Check Lịch sử nạp Ngân Lượng',
    ];
  }

  public function createUsers($data)
  {
    return $this->userRepository->createUsers($data);
  }

  public function findUsername($data)
  {
    $result = $this->userRepository->findUsername($data);
    if (!$result) {
      return ['error' => 'Username không tồn tại. Vui lòng kiểm tra lại!'];
    }
    if ($result->is_active != 1) {
      return ['error' => 'Username đã bị khoá. Vui lòng liên hệ admin'];
    }
    $new_pass = Str::random(6);
    $this->userRepository->updatePass($result, $new_pass);
    return $new_pass;
  }

  public function lockUser($user)
  {
    return $this->userRepository->lockUser($user);
  }

  public function unLockUser($user)
  {
    return $this->userRepository->unLockUser($user);
  }

  public function getUpdateAccountLogs()
  {
    return $this->userRepository->getUpdateAccountLogs();
  }

  public function getAddCoinLogs()
  {
    return $this->userRepository->getAddCoinLogs();
  }
}
