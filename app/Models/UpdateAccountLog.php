<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UpdateAccountLog extends Model
{
  protected $fillable = [
    'username',
    'old_password',
    'new_password',
    'old_email',
    'new_email',
    'old_phone',
    'new_phone',
    'old_birthday',
    'new_birthday',
    'old_gender',
    'new_gender',
    'old_fullname',
    'new_fullname',
    'old_cccd_id',
    'new_cccd_id',
    'old_cccd_date',
    'new_cccd_date',
    'old_cccd_place',
    'new_cccd_place',
    'old_address',
    'new_address',
    'created_by',
    'ip',
  ];
}
