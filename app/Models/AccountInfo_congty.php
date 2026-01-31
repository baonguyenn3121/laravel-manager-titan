<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountInfo_congty extends Model
{
  protected $connection = 'congty';
  protected $table = 'account_info';
  public $timestamps = false;
  protected $fillable = [
    'account_id',
    'username',
    'full_name',
    'birth_date',
    'gender',
    'email',
    'id_country_id',
    'date_country_id',
    'address_country_id',
    'address',
  ];

  public function account()
  {
    return $this->hasOne(Account_congty::class, 'id', 'account_id');
  }
}
