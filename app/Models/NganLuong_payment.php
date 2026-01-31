<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NganLuong_payment extends Model
{
  use HasFactory;
  protected $connection = 'payment';
  protected $table = 'ngan_luong_payments';
  protected $fillable = [
    'order_code',
    'username',
    'total_amount',
    'pay_method',
    'bank_code',
    'merchant_id',
    'ip_user',
    'token',
    'checkout_url',
    'now_coin',
    'real_coin',
    'status',
  ];

  public function accountInfo()
  {
    return $this->belongsTo(AccountInfo_congty::class, 'username', 'username');
  }
}
