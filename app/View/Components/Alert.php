<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
  public $type;
  public $mensaje;
  public function __construct($type = 'nulo', $mensaje = 'nada')
  {

    $this->mensaje = $mensaje;
    switch ($type) {
      case 'info':
        $this->type = "p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400";
        break;
      case 'danger':
        $this->type = "p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400";
        break;
      case 'success':
        $this->type = "p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400";
        break;
      case 'warning':
        $this->type = "p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300";
        break;

      default:
        $this->type = "p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400";
        break;
    }
  }

  // cuando llamen a la clase componente se ejecutara el método render y esta devolvera la vista asignada.
  public function render(): View|Closure|string
  {
    return view('components.alert');
  }
}
