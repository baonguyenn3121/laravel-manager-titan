<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddAccountCoinLog extends Model
{
  protected $fillable = [
    'username',
    'game_id',
    'game_name',
    'old_coin',
    'new_coin',
    'old_all_coin',
    'new_all_coin',
    'created_by',
    'ip',
  ];
}
