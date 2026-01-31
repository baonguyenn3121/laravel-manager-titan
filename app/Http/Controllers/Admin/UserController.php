<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateUserRequest;
use App\Services\UserService;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
  protected $userService;
  public function __construct(UserService $userService)
  {
    $this->userService = $userService;
  }

  public function index()
  {
    $users = $this->userService->getAllUsers();
    $permissionLabels = $this->userService->getPermissionLabelMap();
    return view('admin.users.index', compact('users', 'permissionLabels'));
  }

  public function edit(User $user)
  {
    $permissions = $this->userService->getAllPermissions();
    $userPermissions = $user->permissions->pluck('id')->toArray();
    $permissionLabels = $this->userService->getPermissionLabelMap();
    // $userPermissions = $user->permissions->pluck('name')->toArray();

    return view('admin.users.edit', compact('user', 'permissions', 'userPermissions', 'permissionLabels'));
  }

  public function update(Request $request, User $user)
  {
    $result = $this->userService->updateUserPermissions($user, $request->permissions ?? []);
    session()->flash('success', 'Update quyền thành công cho user: ' . $user->username);
    return redirect(route('admin_users_index'));
  }

  public function show()
  {
    return view('admin.users.create');
  }

  public function create(CreateUserRequest $request)
  {
    $result = $this->userService->createUsers($request->all());
    if ($result) {
      session()->flash('success', 'Tạo User thành công!');
      return redirect(route('admin_users_show'));
    }
    session()->flash('error', 'Tạo User thất bại!');
    return redirect(route('admin_users_show'));
  }

  public function lock(User $user)
  {
    $this->userService->lockUser($user);
    return redirect(route('admin_users_index'));
  }

  public function display()
  {
    $users = $this->userService->getAllUsers();
    $permissionLabels = $this->userService->getPermissionLabelMap();
    return view('admin.users.unlock', compact('users', 'permissionLabels'));
  }

  public function unlock(User $user)
  {
    $this->userService->unLockUser($user);
    return redirect(route('admin_users_display'));
  }

  public function getUpdateAccountLogs()
  {
    $logs = $this->userService->getUpdateAccountLogs();
    return view('admin.users.update-account-log', compact('logs'));
  }

  public function getAddCoinLogs()
  {
    $logs = $this->userService->getAddCoinLogs();
    return view('admin.users.add-coin-log', compact('logs'));
  }
}
