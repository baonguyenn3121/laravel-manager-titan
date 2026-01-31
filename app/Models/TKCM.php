<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TKCM extends Model
{
  protected $connection = 'tkcm';
  protected $table = 'account';
  public $timestamps = false;
  protected $fillable = [
    'username',
    'secpassword',
    'password',
    'rowpass',
    'trytocard',
    'changepwdret',
    'active',
    'LockPassword',
    'trytohack',
    'newlocked',
    'locked',
    'LastLoginIP',
    'PasspodMode',
    'email',
    'cmnd',
    'dob',
    'coin',
    'dateCreate',
    'lockedTime',
    'testcoin',
    'lockedCoin',
    'bklactivenew',
    'bklactive',
    'nExtpoin1',
    'nExtpoin2',
    'nExtpoin4',
    'nExtpoin5',
    'nExtpoin6',
    'nExtpoin7',
    'scredit',
    'nTimeActiveBKL',
    'nLockTimeCard',
    'cfone',
    'cquest',
    'crep',
  ];
}
