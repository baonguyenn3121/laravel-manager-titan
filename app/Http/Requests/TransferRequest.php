<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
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
      'username' => 'required',
      'coin' => 'required|integer|min:1',
      'captcha' => 'required|captcha',
    ];
  }

  public function messages()
  {
    return [
      'username.required' => 'Vui lòng nhập username !',
      'coin.required' => 'Vui lòng nhập số coin cần chuyển !',
      'coin.integer' => 'Số coin cần chuyển phải là một số nguyên !',
      'coin.min' => 'Số coin cần chuyển phải >= 1 !',
      'captcha.required' => 'Vui lòng nhập mã xác thực !',
      'captcha.captcha' => 'Vui lòng nhập đúng captcha !'
    ];
  }
}
