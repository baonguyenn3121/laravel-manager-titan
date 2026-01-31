<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CoinLogAgencyTable extends Component
{
  public $coinLogs;
  public $logType;
  /**
   * Create a new component instance.
   *
   * @return void
   */
  public function __construct($coinLogs, $logType)
  {
    $this->coinLogs = $coinLogs;
    $this->logType = $logType;
  }

  /**
   * Get the view / contents that represent the component.
   *
   * @return \Illuminate\Contracts\View\View|\Closure|string
   */
  public function render()
  {
    return view('components.coin-log-agency-table');
  }
}
