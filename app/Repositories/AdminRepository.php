<?php

namespace App\Repositories;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminRepository
{
  public function create($data)
  {
    return Admin::create([
      'username' => $data['username'],
      'password' => Hash::make($data['password']),
    ]);
  }

  public function findUsername($data)
  {
    return Admin::where('username', $data['username'])->first();
  }

  public function updatePass($result, $new_pass)
  {
    $result['password'] = Hash::make($new_pass);
    return $result->save();
  }
}
