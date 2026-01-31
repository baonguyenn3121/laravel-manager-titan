<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardLog_payment extends Model
{
  use HasFactory;
  protected $connection = 'payment';
  protected $table = 'e_p_g_card_logs';
  protected $fillable = [
    'username',
    'type',
    'seri',
    'code',
    'time_used',
    'amount',
    'real_amount',
    'coin_before',
    'ip',
    'status',
    'transaction_code',
  ];
}
