<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account_congty extends Model
{
  protected $connection = 'congty';
  protected $table = 'account';
  public $timestamps = false;
  protected $fillable = [
    'loginName',
    'fullname',
    'password_hash',
    'quick_reg',
    'remember_token',
    'safecode',
    'Coin',
    'jbcoin',
    'email',
    'phone',
    'typeId',
    'lockpassword',
    'pass_2',
    'dateline',
    'rowpass',
    'pass2_row',
    'locked',
    'login_web_ip',
    'last_login_at',
    'dateCreate',
    'cmnd',
    'cquest',
    'crep',
    'is_daily',
    'reg_ip',
  ];

  public function accountInfos()
  {
    return $this->hasOne(AccountInfo_congty::class, 'account_id', 'id');
  }
}
