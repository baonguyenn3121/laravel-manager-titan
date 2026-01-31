<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckUpdateAccountRequest extends FormRequest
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
    $currentYear = date('Y'); // Lấy năm hiện tại
    return [
      'email' => 'email',
      'phone' => 'min_digits:10|max_digits:10',
      'id_country_id' => 'min:9|max:12',
    ];
  }

  public function messages()
  {
    return [
      'email.email' => 'Email chưa đúng định dạng !',
      'phone.min_digits' => 'Số điện thoại phải là 10 số !',
      'phone.max_digits' => 'Số điện thoại phải là 10 số !',
      'id_country_id.min' => 'CCCD/ Hộ chiếu tối thiểu là 9 kí tự !',
      'id_country_id.max' => 'CCCD/ Hộ chiếu không được vượt quá 12 kí tự !',
    ];
  }
}
