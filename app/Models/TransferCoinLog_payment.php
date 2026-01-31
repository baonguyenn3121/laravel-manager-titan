<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferCoinLog_payment extends Model
{
  use HasFactory;
  protected $connection = 'payment';
  protected $table = 'transfer_coin_logs';
  protected $fillable = [
    'username',
    'game_name',
    'game_id',
    'coin_before',
    'coin_after',
    'coin_transfer',
    'coin_game_target_before',
    'coin_2_game_target',
    'ip',
    'type',
  ];
}
