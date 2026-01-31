<?php

namespace App\Repositories;

use App\Models\Account;
use App\Models\Account_congty;
use App\Models\AccountInfo_congty;
use App\Models\UpdateAccountLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountRepository
{

  public function getAccountByUsername($data)
  {
    return Account_congty::where('loginName', $data['username'])->first();
  }

  public function getAccountInfoById($id)
  {
    return AccountInfo_congty::where('account_id', $id)->first();
  }

  public function updateAccount($account, $accountInfo, $accountData, $accountInfoData, $ip, $user)
  {
    $hasAccountChanges = false;
    $hasAccountInfoChanges = false;

    DB::beginTransaction();

    try {
      $logData = [
        'username' => $account->loginName,
        'ip' => $ip,
        'created_by' => $user->username,
        'created_at' => now(),
        'updated_at' => now(),
      ];

      // Cập nhật model $account
      foreach ($accountData as $key => $value) {
        if ($key === 'password_hash') {
          if (!empty($value) && md5($value) !== $account->$key) {
            $logData['old_password'] = $account->$key;
            $logData['new_password'] = md5($value);
            $account->$key = md5($value);
            $hasAccountChanges = true;
          }
        } elseif ($key === 'password2') {
          if (!empty($value) && md5($value) !== $account->$key) {
            $logData['old_password2'] = $account->$key;
            $logData['new_password2'] = md5($value);
            $account->$key = md5($value);
            $hasAccountChanges = true;
          }
        } elseif ($account->$key !== $value) {
          if ($key === 'email') {
            $logData['old_email'] = $account->$key;
            $logData['new_email'] = $value;
          } elseif ($key === 'phone') {
            $logData['old_phone'] = $account->$key;
            $logData['new_phone'] = $value;
            $account->is_active = 0;
          }
          $account->$key = $value;
          $hasAccountChanges = true;
        }
      }

      // Cập nhật model $accountInfo
      foreach ($accountInfoData as $key => $value) {
        if ($accountInfo->$key !== $value) {
          switch ($key) {
            case 'birth_date':
              $logData['old_birthday'] = $accountInfo->$key;
              $logData['new_birthday'] = $value;
              break;
            case 'gender':
              $logData['old_gender'] = $accountInfo->$key;
              $logData['new_gender'] = $value;
              break;
            case 'full_name':
              $logData['old_fullname'] = $accountInfo->$key;
              $logData['new_fullname'] = $value;
              break;
            case 'id_country_id':
              $logData['old_cccd_id'] = $accountInfo->$key;
              $logData['new_cccd_id'] = $value;
              break;
            case 'date_country_id':
              $logData['old_cccd_date'] = $accountInfo->$key;
              $logData['new_cccd_date'] = $value;
              break;
            case 'address_country_id':
              $logData['old_cccd_place'] = $accountInfo->$key;
              $logData['new_cccd_place'] = $value;
              break;
            case 'address':
              $logData['old_address'] = $accountInfo->$key;
              $logData['new_address'] = $value;
              break;
          }
          $accountInfo->$key = $value;
          $hasAccountInfoChanges = true;
        }
      }

      // Lưu nếu có thay đổi
      if ($hasAccountChanges) {
        $account->save();
      }

      if ($hasAccountInfoChanges) {
        $accountInfo->save();
      }

      // Lưu log nếu có bất kỳ thay đổi nào
      if ($hasAccountChanges || $hasAccountInfoChanges) {
        UpdateAccountLog::insert([$logData]); // insert 1 bản ghi duy nhất
      }
      DB::commit();
      return $hasAccountChanges || $hasAccountInfoChanges;
    } catch (\Exception $e) {
      DB::rollBack();
      Log::error($e->getMessage());
      return false;
    }
  }

  public function getAllAccountByUsername($data)
  {
    return Account_congty::with('accountInfos')->where('loginName', $data['username'])->get();
  }

  public function getAllAccountByEmail($data)
  {
    return Account_congty::with('accountInfos')->where('email', $data['email'])->get();
  }

  public function getAllAccountByPhone($data)
  {
    return Account_congty::with('accountInfos')->where('phone', $data['phone'])->get();
  }

  public function getAllAccountByCccd($data)
  {
    return AccountInfo_congty::with('account')->where('id_country_id', $data['cccd'])->get();
  }
}
