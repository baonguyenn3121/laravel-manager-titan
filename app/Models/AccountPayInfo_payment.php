<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountPayInfo_payment extends Model
{
  use HasFactory;
  protected $connection = 'payment';
  protected $table = 'account_pay_infos';
  protected $fillable = [
    'username',
    'id_account',
    'now_coin',
    'all_coin',
    'pass_recheck_auth',
    'status',
    'force_logout',
    'is_admin',
  ];
}
