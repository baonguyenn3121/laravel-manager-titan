<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserIsActive
{
  public function handle(Request $request, Closure $next)
  {
    if (Auth::check() && !Auth::user()->is_active) {
      Auth::logout(); // Đăng xuất user
      session()->flash('error', 'Tài khoản của bạn đã bị khoá. Vui lòng liên hệ admin !');
      return redirect()->route('login');
    }

    return $next($request);
  }
}
