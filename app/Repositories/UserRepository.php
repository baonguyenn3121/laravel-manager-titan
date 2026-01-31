<?php

namespace App\Repositories;

use App\Models\AddAccountCoinLog;
use App\Models\UpdateAccountLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UserRepository
{
  public function create($data)
  {
    return User::create([
      'username' => $data['username'],
      'password' => Hash::make($data['password']),
      'phone' => $data['phone'],
      'email' => $data['email'],
    ]);
  }

  public function find($data)
  {
    return User::where('email', $data['email'])->where('phone', $data['phone'])->first();
  }

  public function update($result, $password)
  {
    $result->password_hash = md5($password);
    return $result->save();
  }

  public function updateEmail($user, $email)
  {
    $user->email = $email;
    return $user->save();
  }

  public function findEmail($email)
  {
    return User::where('email', $email)->first();
  }

  public function updatePhone($user, $phone)
  {
    $user->phone = $phone;
    return $user->save();
  }



  public function createUsers($data)
  {
    return User::create([
      'username' => $data['username'],
      'password' => Hash::make($data['password']),
    ]);
  }

  public function getAllUsers()
  {
    return User::all();
  }

  public function getAllPermissions()
  {
    return Permission::all();
  }

  public function syncPermissions(User $user, array $permissions)
  {
    $user->syncPermissions($permissions);
  }

  public function findUsername($data)
  {
    return User::where('username', $data['username'])->first();
  }

  public function updatePass($result, $new_pass)
  {
    $result['password'] = Hash::make($new_pass);
    return $result->save();
  }

  public function lockUser($user)
  {
    $user->is_active = 0;
    $user->save();
  }

  public function unLockUser($user)
  {
    $user->is_active = 1;
    $user->save();
  }

  public function getUpdateAccountLogs()
  {
    return UpdateAccountLog::orderBy('created_at', 'desc')->get();
  }

  public function getAddCoinLogs()
  {
    return AddAccountCoinLog::orderBy('created_at', 'desc')->get();
  }
}
