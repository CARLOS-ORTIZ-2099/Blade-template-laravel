# Blade Template

Blade es un sistema de plantilla para php potente, a diferencía de otros mototres de plantilla php, blade no limita la escritura de código php, de echo blade se compila en php puro y se guarda en cache mejorando así la eficiencia de carga de estos archivos.
Los archivos blade se guardan en la carpeta **/resources/views** y terminan con la extensión **.blade.php**

## Visualización de datos

Los datos se pasan como segundo parametro de la función global "view" y se visualizan encerrandolos con dobles "{{}}"

```php
  Route::get('/', function () {
    return view('welcome', ['name' => 'Samantha']);
  });
```

```php
  Hello, {{ $name }}.
```

**_Al usar "{{}}" por defecto blade usa la función htmlspecialchars que escapa cualquier código html, evitando así código malicioso_**

Si queremos evitar que se escapen los caracteres debemos hacer esto :

```php
  {!!$name!!}
```

Así mismo podemos usar cualquier lógica php que querramos dentro de las llaves

```php
  The current UNIX timestamp is {{ time() }}.
  {{ $number%2 == 0? "es par" : "es impar" }}
```

## Marcos de Blade y JavaScript

Muchos farmework y/o librerias js utilizan los "{{}}" para representar sus expresiones al igual que blade.
Para evitar que blade lo interprete como php, debemos anteponerle a la expresion el "@" de esta forma blade no
interpretara esto como código php y dejara la tarea del renderizado al framework correspondiete

```php
  <h1>Laravel</h1>

  Hello, @{{ name }}.
```

## Representación de JSON

A veces, puedes pasar una matriz a tu vista con la intención de renderizarla como JSON para inicializar una variable de JavaScript, podemos representar un JSON como el siguiente de las siguientes maneras :

```php
  @php
    $array =[ "name" => 'maria', "address" => 'city center' ];
  @endphp
```

### Primer forma

```php
  <script>
    var app = <?php echo json_encode($array); ?>;
  </script>
```

### Segunda forma

```php
  <script>
    var app = {{ Illuminate\Support\Js::from($array) }};
  </script>
```

### Tercer forma

```php
  <script>
    var app = {{ Js::from($array) }};
  </script>
```

## Directivas de Blade

Blade proporciona atajos prácticos para estructuras de control PHP comunes, como sentencias condicionales y bucles.

### Declaraciones If

```php
  @if (count($records) === 1)
    I have one record!
  @elseif (count($records) > 1)
    I have multiple records!
  @else
    I don't have any records!
  @endif
```

### Declaraciones Unless

**espera un valor false para ejecutar una sentencia**

```php
  @unless (false)
    <p>este valor es false</p>
  @endunless
```

### Declaraciones Isset y Empty

```php
  @isset($records)
    // $records is defined and is not null...
  @endisset

  @empty($records)
    // $records is "empty"...
  @endempty
```

### Declaraciones Switch

```php
  @switch($i)
    @case(1)
      First case...
      @break

    @case(2)
      Second case...
      @break

    @default
      Default case...
  @endswitch
```

### Bucles

```php
  @for ($i = 0; $i < 10; $i++)
    The current value is {{ $i }}
  @endfor

  @foreach ($users as $user)
    <p>This is user {{ $user->id }}</p>
  @endforeach

  @forelse ($users as $user)
    <li>{{ $user->name }}</li>
  @empty
    <p>No users</p>
  @endforelse

  @while (true)
    <p>I'm looping forever.</p>
  @endwhile
```

### Continue y Break

```php
  @foreach ($users as $user)
    @if ($user->type == 1)
      @continue
    @endif

    <li>{{ $user->name }}</li>

    @if ($user->number == 5)
      @break
    @endif
  @endforeach
```

### La variable loop

Al iterar un foreach habrá una variable $loop disponible dentro del bucle.
Esta variable proporciona acceso a información útil, como el índice del bucle actual y si esta es la primera o la última iteración del bucle

```php
  @foreach ($users as $user)
    @if ($loop->first)
      This is the first iteration.
    @endif

    @if ($loop->last)
      This is the last iteration.
    @endif

    <p>This is user {{ $user->id }}</p>
  @endforeach
```

**la variable $loop tambien tiene otras propiedades para saber más checa la documentación :**
**https://laravel.com/docs/12.x/blade#the-loop-variable**

## Estilos condicionales

### Directiva @class

La directiva class sirve para declarar clases css a los elementos html
esta recibe un arreglo asociativo donde las claves serán las clases css
y los valores serán booleanos que determinaran si dicha clase css se
aplica o no dependiendo de si es true o false

```php
  @php
    $isActive = false;
    $hasError = true;
  @endphp

  <span @class([
      'p-4',
      'font-bold' => $isActive,
      'text-gray-500' => ! $isActive,
      'bg-red' => $hasError,
  ])></span>

  <span class="p-4 text-gray-500 bg-red"></span>
```

### Directiva @style

se puede utilizar para agregar condicionalmente estilos CSS en línea

```php
  @php
    $isActive = true;
  @endphp

  <span @style([
      'background-color: red',
      'font-weight: bold' => $isActive,
  ])></span>

  <span style="background-color: red; font-weight: bold;"></span>
```

## Atributos adicionales

blade proporciona directivas para poder trabajar más fácilmente con elementos html, a continuación se prresenta sólo alguna de ellas, para más información dirijase a la documentación
**https://laravel.com/docs/12.x/blade#additional-attributes**

### Directiva @checked

```php
  <input
    type="checkbox"
    name="active"
    value="active"
    @checked(old('active', $user->active))
  />
```

### Directiva @disabled

```php
  <button type="submit" @disabled($errors->isNotEmpty())>Submit</button>
```

## Directiva include

La directiva de Blade @include permite incluir una vista de Blade desde otra vista. Todas las variables disponibles para la vista principal estarán disponibles para la vista incluida:
**_aunque cabe señalar que los componentes d ebladse brindan una funcionalidad similar y ofrecen otros beneficios_**

```php
  @php
    $variable_padre ='Esta es una variable que proviene del padre';
  @endphp

  @include('posts.prueba', ['variable_propia' => 'esta es una variable que se pasa como parametro'])
```

## PHP sin procesar

En algunas situaciones, resulta útil incrustar código PHP en las vistas.

```php
  @php
    $counter = 1;
  @endphp
```

## Componentes

Existen dos enfoques para escribir componentes: componentes basados ​​en clases y componentes anónimos.

-   componente basado en clases
    podemos usar comandos artisan

    ```bash
      php artisan make:component Alert
    ```

    Este comando creara una clase y una vista relacionada a dicha clase,
    la clase se guardara en **app/View/Components/Alert.php** y la vista en **resources/views/components/alert.blade.php**

-   componente anonimo (un componente con solo una plantilla Blade y sin clase)
    podemos usar la bandera --view en el comando artisan
    ```bash
      php artisan make:component Forms --view
    ```
    El comando anterior creará un archivo Blade en **resources/views/components/forms.blade.php**

## Renderizado de Componentes

podemos mostrar nuestro componente con pico parentesis de apertura seguido de x- y seguida del nombre de la clase del componente

```php
  <x-alert/>

  <x-user-profile/>
```

si la clase del componente se encuentra anidada podemos acceder a dicha clase con la notación de "."

```php
  <x-inputs.button/>
```

## Pasando datos a componentes de clase

podemos pasar datos a los componentes en forma de atributos, pero su clase correspondiente deberá esperar en su constructor los parametros mandados con el mismo nombre.
Todas las propiedades públicas de un componente estarán disponibles automáticamente en la vista del componente.

```bash
  <x-alert type="error" :message="$message"/>
```

```php

  namespace App\View\Components;

  use Illuminate\View\Component;
  use Illuminate\View\View;

  class Alert extends Component
  {
      public function __construct(
        public string $type,
        public string $message,
      ) {}

      public function render(): View
      {
        return view('components.alert');
      }
  }

```

puede mostrar el contenido de las variables públicas de su componente haciendo eco de las variables por nombre:

```php
  <div class="alert alert-{{ $type }}">
    {{ $message }}
</div>
```

## Métodos de componentes

Además de las variables públicas disponibles para la plantilla de componente, se puede invocar cualquier método público del componente.

```php
  public function isSelected(string $option): bool
  {
    return $option === $this->selected;
  }
```

podemos ejecutar el método desde la plantilla así

```php
  <option {{ $isSelected($value) ? 'selected' : '' }} value="{{ $value }}">
    {{ $label }}
  </option>
```

## Atributos del componente

Aveces vamos a querer pasar atributos que no forman parte del funcionamiento del componente, como clases css, todos aquellos atributos que no forman parte del constructor de la clase del componente se añadiran a una variable "$attributes" todos estos atributos se pueden representar directamente en el componente

```php
  <x-alert type="error" :message="$message" class="mt-4"/>
```

```php
  <div {{ $attributes }}>
    <!-- Component content -->
  </div>
```

## Atributos predeterminados/combinados

puede que necesite especificar valores predeterminados para los atributos o combinar valores adicionales en algunos atributos del componente. Para ello, puede usar el merge método del contenedor de atributos. Este método es especialmente útil para definir un conjunto de clases CSS predeterminadas que siempre deben aplicarse a un componente:

```php
  <x-alert type="error" :message="$message" class="mb-4"/>

  <div {{ $attributes->merge(['class' => 'alert alert-'.$type]) }}>
    {{ $message }}
  </div>
  // el renderizado final sería así
  <div class="alert alert-error mb-4">
    <!-- Contents of the $message variable -->
  </div>

```

## Slots

nos ayudan en la composición de un componente, tenemos los slots nombrados y slots anonimos.
**todos los slots nombrados se podran renderizar invocandolos con su nombre definido en la propiedad "name", mientras aquellos que no tengan nombre se guardaran en la variable $slot**

```php

 <!-- /resources/views/components/alert.blade.php -->
    // definición del componente de alerta
    <span class="alert-title">{{ $title }}</span>

    <div class="alert alert-danger">
        {{ $slot }}
    </div>

  // llamamos al componente y le inyectamos contenido

  <x-alert>

    // slot nombrado
    <x-slot name='title'>
      Server Error
    </x-slot>

    // slot anonimo
    <strong>Whoops!</strong> Something went wrong!

  </x-alert>
```

## Propiedades/Atributos de los datos en componentes anonimos

Dado que los componentes anónimos no tienen ninguna clase asociada, es posible que se pregunte cómo diferenciar qué datos se deben pasar al componente como variables y qué atributos se deben colocar en la bolsa de atributos del componente .

Puede especificar qué atributos deben considerarse variables de datos mediante la @propsdirectiva en la parte superior de la plantilla Blade de su componente.

```php
  <x-alert type="error" :message="$message" class="mb-4"/>

  <!-- /resources/views/components/alert.blade.php -->

  @props(['type' => 'info', 'message'])

  <div {{ $attributes->merge(['class' => 'alert alert-'.$type]) }}>
      {{ $message }}
  </div>
```

## Diseños de layouts

Podemos definir una plantilla base que se repita en todas partes de nuestra aplicación , esto nos evita tener
que estar creando plantillas cada sección del sistema

### Diseños que utilizan componentes

**Definición del componente de diseño**

```php
  <!-- resources/views/components/layout.blade.php -->

  <html>
    <head>
      <title>{{ $title ?? 'Todo Manager' }}</title>
    </head>
    <body>
      <h1>Todos</h1>
      <hr/>
      {{ $slot }}
    </body>
  </html>
```

**Aplicación del componente de diseño**

```php
  <!-- resources/views/tasks.blade.php -->
  <x-layout>
    // slot nombrado
    <x-slot name='title'>
        Custom Title
    </x-slot>
    // este contenido pasara a guardarse en $slot
    @foreach ($tasks as $task)
      <div>{{ $task }}</div>
    @endforeach
  </x-layout>
```

---

### Diseños que utilizan herencia de plantillas

Los diseños también se pueden crear mediante la herencia de plantillas. Esta era la principal forma de crear aplicaciones antes de la introducción de los componentes .

**Definición de un diseño de herencia**
la directiva @yield sirve para mostrar un contenido según su nombre dado, La @yield directiva también acepta un valor predeterminado como segundo parámetro

```php
  <!-- resources/views/layouts/app.blade.php -->

  <html>
    <head>
      <title>App Name - @yield('title', 'titulo por defecto')</title>
    </head>
    <body>
      @yield('sidebar')

      <div class="container">
        @yield('content')
      </div>
    </body>
  </html>
```

**Extender un diseño**
usamos la directiva @extends para extender el diseño indicado, la directiva @section sirve para definir la variable y el valor que luego se ha
de mostrar con la directiva @yield, cuando el valor a pasar es muy extenso usamos @endsection y dentro definir el contenido variable

```php
  <!-- resources/views/child.blade.php -->

  @extends('layouts.app')

  @section('title', 'Page Title')

  @section('sidebar')
      <p>This is appended to the master sidebar.</p>
  @endsection

  @section('content')
      <p>This is my body content.</p>
  @endsection
```

## Directiva stack

con stack declaramos un espacio donde cada elemento con el mismo
identificador se va a apilar sobre otro, si usaramos la directiva @yield este contenido no se podría apilar

```php
  @stack('js')
```

```php
  @push('js')
    <script src="modal.js"></script>
  @endpush

  @push('js')
    <script src="footer.js"></script>
  @endpush

  @push('js')
    <script src="sidebar.js"></script>
  @endpush

```
