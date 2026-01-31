<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardInfo_payment extends Model
{
  use HasFactory;
  protected $connection = 'payment';
  protected $table = 'e_p_g_card_infos';
  protected $fillable = [
    'seri',
    'code',
    'time_creat',
    'time_expired',
    'amount',
    'real_amount',
    'status',
    'creat_by',
    'used_for_username',
    'agency_used_for_username',
    'creat_for_agency',
    'time_used',
    'note',
  ];
}
