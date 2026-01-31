<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRegisterRequest;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetRequest;
use App\Services\Users\SendService;
use Illuminate\Support\Facades\Auth;
use App\Services\Admins\RegisterService;
use App\Services\Admins\ResetService;
use App\Services\UserService;

class AuthController extends Controller
{
  private $sendService;
  private $adminRegisterService;
  private $adminResetService;
  private $userService;

  public function __construct(
    SendService $sendService,
    RegisterService $adminRegisterService,
    ResetService $adminResetService,
    UserService $userService
  ) {

    $this->sendService = $sendService;
    $this->adminRegisterService = $adminRegisterService;
    $this->adminResetService = $adminResetService;
    $this->userService = $userService;
  }

  public function login()
  {
    return view('auth.login');
  }

  public function loginUser(LoginRequest $request)
  {
    // $recaptchaResponse = $request['g-recaptcha-response'];
    // $secretKey = env('RECAPTCHA_SECRET_KEY_V2', '');
    // $url_recaptcha_response = env('URL_RECAPTCHA_RESPONSE', '');

    // $response = file_get_contents("{$url_recaptcha_response}?secret={$secretKey}&response={$recaptchaResponse}");
    // $responseKeys = json_decode($response, true);

    // if (($responseKeys["success"]) == false) {
    //   session()->flash('error', 'Vui lòng xác thực recaptcha!');
    //   return redirect(route('login'));
    // }

    $credentials = [
      'username' => $request->username,
      'password' => $request->password,
      'is_active'  => 1,
    ];
    $remember = $request->has('remember');
    if (!Auth::attempt($credentials, $remember)) {
      session()->flash('error', 'Tài khoản không hợp lệ hoặc đã bị khoá. Vui lòng kiểm tra lại hoặc liên hệ admin !');
      return redirect(route('login'));
    }
    return redirect(route('home'));
  }

  public function logout()
  {
    Auth::logout();
    return redirect(route('login'));
  }

  public function reset()
  {
    return view('auth.reset');
  }

  public function resetPass(ResetRequest $request)
  {
    $data = $request->all();
    $result = $this->userService->findUsername($data);
    if (isset($result['error'])) {
      session()->flash('error', $result['error']);
      return redirect(route('reset'));
    }
    if ($result) {
      session()->flash('success', "Mật khẩu mới: $result");
      return redirect(route('login'));
    }
    session()->flash('error', 'Lấy mật khẩu mới thất bại, vui lòng liên hệ admin!');
    return redirect(route('login'));
  }





  // public function signup()
  // {
  //   return view('auth.admin-register');
  // }

  // public function registerAdmin(AdminRegisterRequest $request)
  // {
  //   $data = $request->all();

  //   // $recaptchaResponse = $data['g-recaptcha-response'];
  //   // $secretKey = env('RECAPTCHA_SECRET_KEY_V2', '');
  //   // $url_recaptcha_response = env('URL_RECAPTCHA_RESPONSE', '');

  //   // $response = file_get_contents("{$url_recaptcha_response}?secret={$secretKey}&response={$recaptchaResponse}");
  //   // $responseKeys = json_decode($response, true);

  //   // if (($responseKeys["success"]) == false) {
  //   //   session()->flash('error', 'Vui lòng xác thực recaptcha!');
  //   //   return redirect(route('signup'));
  //   // }

  //   $result = $this->adminRegisterService->handle($data);
  //   if ($result) {
  //     session()->flash('success', 'Tài khoản đã được đăng kí thành công. Mời Anh/Chị đăng nhập!');
  //     return redirect(route('signin'));
  //   }
  //   session()->flash('error', 'Tài khoản đăng ký thất bại. Vui lòng liên hệ admin!');
  //   return redirect(route('signup'));
  // }

  public function signin()
  {
    return view('auth.admin-login');
  }

  public function loginAdmin(LoginRequest $request)
  {
    // $recaptchaResponse = $request['g-recaptcha-response'];
    // $secretKey = env('RECAPTCHA_SECRET_KEY_V2', '');
    // // $secretKey = env('RECAPTCHA_SECRET_KEY_V3', '');
    // $url_recaptcha_response = env('URL_RECAPTCHA_RESPONSE', '');

    // $response = file_get_contents("{$url_recaptcha_response}?secret={$secretKey}&response={$recaptchaResponse}");
    // $responseKeys = json_decode($response, true);

    // // Kiểm tra reCAPTCHA V2
    // if (($responseKeys["success"]) == false) {
    //   session()->flash('error', 'Vui lòng xác thực recaptcha!');
    //   return redirect(route('signin'));
    // }

    // // Kiểm tra điểm reCAPTCHA V3
    // // if (!$responseKeys['success'] || $responseKeys['score'] < 0.5) {
    // //   session()->flash('error', 'Xác thực reCAPTCHA thất bại!');
    // //   return redirect(route('login'));
    // // }

    $credentials = [
      'username' => $request->username,
      'password' => $request->password,
    ];
    if (Auth::guard('admin')->attempt($credentials)) {
      return redirect(route('admin_home'));
    }
    session()->flash('error', 'Thông tin không đúng, vui lòng kiểm tra lại !');
    return redirect(route('signin'));
  }

  public function signout()
  {
    Auth::guard('admin')->logout();
    return redirect(route('signin'));
  }

  // public function adminReset()
  // {
  //   return view('auth.admin-reset');
  // }

  // public function adminResetPass(Request $request)
  // {
  //   $data = $request->all();
  //   $result = $this->adminResetService->handle($data);
  //   if (isset($result['error'])) {
  //     session()->flash('error', $result['error']);
  //     return redirect(route('reset_admin'));
  //   }
  //   if ($result) {
  //     // session()->flash('success', "Vui lòng check mail để lấy mật khẩu mới!");
  //     session()->flash('success', "Mật khẩu mới: $result");
  //     return redirect(route('signin'));
  //   }
  //   session()->flash('error', 'Lấy mật khẩu mới thất bại, vui lòng liên hệ admin!');
  //   return redirect(route('signin'));
  // }
}
