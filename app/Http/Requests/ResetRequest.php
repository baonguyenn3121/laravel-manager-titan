<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetRequest extends FormRequest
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
      'captcha' => 'required|captcha',
    ];
  }

  public function messages()
  {
    return [
      'username.required' => 'Vui lòng nhập username !',
      'username.regex' => 'Username không đúng định dạng !',
      'captcha.required' => 'Vui lòng nhập mã xác thực !',
      'captcha.captcha' => 'Vui lòng nhập đúng captcha !'
    ];
  }
}
