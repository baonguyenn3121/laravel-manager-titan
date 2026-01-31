<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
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
      'username' => 'required|regex:/^[a-z0-9]{6,31}$/|unique:users',
      'password' => 'required|min:6',
      'captcha' => 'required|captcha',
    ];
  }

  public function messages()
  {
    return [
      'username.required' => 'Vui lòng nhập Tên đăng nhập !',
      'username.regex' => 'Tên đăng nhập không đúng định dạng !',
      'username.unique' => 'Tên đăng nhập đã tồn tại !',
      'password.required' => 'Vui lòng nhập mật khẩu !',
      'password.min' => 'Mật khẩu phải nhập ít nhất là 6 kí tự !',
      'captcha.required' => 'Vui lòng nhập mã xác thực !',
      'captcha.captcha' => 'Vui lòng nhập đúng captcha !'
    ];
  }
}
