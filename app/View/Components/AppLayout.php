<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AppLayout extends Component
{

  public $summary;
  public function __construct($summary = 'null')
  {
    $this->summary = $summary;
  }


  public function render(): View|Closure|string
  {
    return view('layout.app');
  }
}
