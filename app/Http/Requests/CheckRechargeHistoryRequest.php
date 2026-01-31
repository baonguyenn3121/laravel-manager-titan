<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckRechargeHistoryRequest extends FormRequest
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
      'from_date' => 'required|date',
      'to_date' => 'required|date',
    ];
  }

  public function messages()
  {
    return [
      'username.required' => 'Vui lòng nhập Username !',
      'from_date.required' => 'Vui lòng chọn ngày bắt đầu !',
      'to_date.required' => 'Vui lòng chọn ngày kết thúc !',
    ];
  }

  public function withValidator($validator)
  {
    $validator->after(function ($validator) {
      $from = $this->input('from_date');
      $to = $this->input('to_date');

      if ($from && $to) {
        $fromDate = strtotime($from);
        $toDate = strtotime($to);

        if ($fromDate > $toDate) {
          $validator->errors()->add('to_date', 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.');
        }
      }
    });
  }
}
