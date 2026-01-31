<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

class CustomUserProvider extends EloquentUserProvider
{
  public function validateCredentials(Authenticatable $user, array $credentials)
  {
    $plain = $credentials['password'];
    return md5($plain) === $user->getAuthPassword(); // So sánh với md5
  }
}
