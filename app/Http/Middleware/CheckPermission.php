<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
   * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
   */
  public function handle(Request $request, Closure $next, $permission): Response
  {
    // Kiểm tra nếu user có quyền
    if (Auth::check() && Auth::user()->can($permission)) {
      return $next($request);
    }
    session()->flash('error', 'Bạn không có quyền truy cập chức năng này!');
    return redirect(route('home'));
  }
}
