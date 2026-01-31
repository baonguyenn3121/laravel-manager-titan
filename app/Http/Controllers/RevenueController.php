<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckRevenueRequest;
use App\Services\Revenues\CheckService;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
  private $checkService;

  public function __construct(
    CheckService $checkService,
  ) {
    $this->checkService = $checkService;
  }

  public function check()
  {
    return view('revenue.check');
  }

  public function checkRevenue(CheckRevenueRequest $request)
  {
    $data = $request->all();
    $transferCoin = $this->checkService->handle($data);
    if ($data['game'] == "1") {
      $coinGameTKCM = $this->checkService->handle2();
    }
    return view('revenue.info', compact('transferCoin', 'coinGameTKCM', 'data'));
  }
}
