<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
  protected $fillable = [
    'username',
    'password',
    'is_admin',
  ];

  protected $hidden = [
    'password',
    'remember_token',
  ];

  public function getAuthIdentifierName()
  {
    return 'username'; // Trường bạn muốn sử dụng để xác thực
  }

  public function getAuthIdentifier()
  {
    return $this->username; // Trả về username để xác thực
  }
}
