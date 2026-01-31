<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddAccountCoinRequest extends FormRequest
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
      'game' => 'required',
      'username' => 'required',
      'coin' => 'required',
    ];
  }

  public function messages()
  {
    return [
      'game.required' => 'Vui lòng chọn Game !',
      'username.required' => 'Vui lòng nhập Username !',
      'coin.required' => 'Vui lòng nhập số Coin !',
    ];
  }
}
