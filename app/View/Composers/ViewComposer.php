<?php

namespace App\View\Composers;

use Illuminate\View\View;

class ViewComposer
{

  public function compose(View $view): void
  {
    $view->with("messageComposer", "Este es un mensaje global definido en un composer");
  }
}
