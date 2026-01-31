<?php

namespace App\Services\Users;

use App\Mail\SendMail;
use App\Repositories\AccountRepository;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendService
{
  private $accountRepository;

  public function __construct(AccountRepository $accountRepository)
  {
    $this->accountRepository = $accountRepository;
  }

  // public function handle($data)
  // {
  //   $result = $this->accountRepository->find($data);
  //   if (!$result) {
  //     Log::error('Reset password: ', [$data['username'], $data['email'], 'Username & Email đã nhập không khớp với database']);
  //     return false;
  //   }
  //   if ($result->locked) {
  //     Log::error('Reset Password:', [$result->loginName => 'Username bị khoá']);
  //     return false;
  //   }
  //   $password = Str::random(6);
  //   $this->accountRepository->update($result, $password);
  //   try {
  //     Mail::to($result['email'])->send(new SendMail($result->loginName, $password));
  //     return true;
  //     // return $password;
  //   } catch (\Exception $e) {
  //     Log::error('sendEmail:' . $e->getMessage());
  //     return false;
  //   }
  // }
}
