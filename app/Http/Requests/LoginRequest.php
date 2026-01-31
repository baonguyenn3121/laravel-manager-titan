<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   *
   * @return bool
   */
  public function authorize()
  {
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, mixed>
   */
  public function rules()
  {
    return [
      'username' => 'required|regex:/^[A-Za-z0-9]{3,31}$/',
      'password' => 'required',
      // 'g-recaptcha-response' => 'required',
      // 'captcha' => 'required|captcha',
    ];
  }

  public function messages()
  {
    return [
      'username.required' => 'Vui lòng nhập username !',
      'username.regex' => 'Username không đúng định dạng !',
      'password.required' => 'Vui lòng nhập mật khẩu !',
      // 'g-recaptcha-response.required' => 'Vui lòng xác thực reCAPTCHA !',
      // 'captcha.required' => 'Vui lòng nhập mã xác thực !',
      // 'captcha.captcha' => 'Vui lòng nhập đúng captcha !'
    ];
  }
}
