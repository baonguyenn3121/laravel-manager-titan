<?php

namespace App\Services\Accounts;

use App\Repositories\AccountRepository;

class UpdateService
{
  private $accountRepository;

  public function __construct(AccountRepository $accountRepository)
  {
    $this->accountRepository = $accountRepository;
  }

  public function handle($account, $accountInfo, $data, $ip, $user)
  {
    $accountFields = ['password_hash', 'password2', 'email', 'phone'];
    $accountInfoFields = [
      'birth_date',
      'gender',
      'full_name',
      'id_country_id',
      'date_country_id',
      'address_country_id',
      'address'
    ];
    $accountData = array_intersect_key($data, array_flip($accountFields));
    $accountInfoData = array_intersect_key($data, array_flip($accountInfoFields));

    //Chuyển đổi birth_date & date_country_id thành định dạng chuẩn "Y-m-d H:i:s"
    // foreach (['birth_date', 'date_country_id'] as $field) {
    //   if (!empty($accountInfoData[$field])) {
    //     $timestamp = strtotime($accountInfoData[$field]);

    //     // Kiểm tra nếu chuỗi hợp lệ
    //     if ($timestamp !== false) {
    //       $accountInfoData[$field] = date('Y-m-d H:i:s', $timestamp);
    //     } else {
    //       // Nếu sai định dạng, có thể log lỗi hoặc bỏ qua
    //       unset($accountInfoData[$field]); // hoặc throw exception nếu cần nghiêm ngặt
    //     }
    //   }
    // }
    return $this->accountRepository->updateAccount($account, $accountInfo, $accountData, $accountInfoData, $ip, $user);
  }
}
