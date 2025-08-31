<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
  <style>
    h2 {
      color: tomato
    }
  </style>
  <h1>hola desde el index page</h1>

  <h2>Renderización de variables en laravel con blade</h2>
  {{-- laravel nos provee de un motor de plantilla llamado blade este nos permite renderizar nuestras vistas asi: --}}

   {{-- con esto escapamos los valores de las variables (recomendado)--}}
      {{$etiqueta}}

   {{-- con esto no escapamos los valores de las variables no es recomendado ya que por este medio podrían inyectarnos código malicioso--}}
      {!!$etiqueta!!}

  {{-- aqui le indicamos a laravel que no debe interpretar esto como una variable php si no más bien como una variable js  --}}
      @{{$global}}

  <h2>Directiva "@ json"</h2>
    <script>
      // recibiendo un array desde el backen y haciendo la conversion json
      // primer forma
      /*  let posts = {!!json_encode($posts)!!};
          console.log(posts);
      */

      // segunda forma
        let posts = @json($posts);
        console.log(posts);
    </script>



  <h2>Directivas condicionales</h2>
    <h3>Condicional IF</h3>
      @if (true)
        <p>este valor es true</p>  
      @else <p>este valor no es verdadero</p>

      @endif

    <h3>Unless</h3>
      @unless (false)
        <p>este valor es false</p>
      @endunless

    <h3>Isset</h3>
      @isset($etiqueta)
        <p>este valor existe y esta establecido</p>
      @endisset

    <h3>Empty</h3>
      @empty($nulo)
        <p>esta vacio o no existe</p>
      @endempty


    <h3>Switch</h3>
      @switch($dia)
        @case(1)
          <p>es lunes</p>
        @break
        @case(2)
          <p>es martes</p>
        @break    
        @case(3)
          <p>es miercoles</p>
        @break
        @case(4)
          <p>es jueves</p>
        @break
        @case(5)
          <p>es viernes</p>
        @break
        @default
          <p>debe ser sabado o domingo</p>

      @endswitch



  <h2>Directivas Environments</h2>
    @env('local')
        <p>LOCAL</p>
    @endenv
    
  <h2>Bucles</h2>    
    <h3>For Each</h3>
      <ul>
        @foreach ($posts as $post)
          <li>
          <h2> {{$post['title']}}</h2>
          <p>{{$post['content']}}  </p>
          
          </li>      
        @endforeach
      </ul>
    
    <h3>For Else</h3>  
      <ul>
        @forelse ($postsEmpty as $post)
          <li>
          <h2> {{$post['title']}}</h2>
          <p>{{$post['content']}}  </p>
              
          </li> 
          @empty
          <p>no hay datos para mostrar</p> 
        @endforelse
      </ul>


    {{-- Declararando lógica php en blade --}}  
    @php
      $count=10;
      $init = 1;    
    @endphp  
    
    <h3>For</h3>  
      @for($i = 1; $i <= $count; $i++)
        <p>{{ str_repeat('*', $i)}}</p>
      @endfor



    <h3>While</h3>    
      @while ($count >= $init)
        <p>{{str_repeat('*', $count)}}</p>
          @php
            $count-=1;   
          @endphp
      @endwhile


    <h3>Continue</h3>  
      @for ($i =0; $i < 10; $i++)
        @continue($i % 3 == 0)

        <li>{{$i}}</li>
      @endfor




    <h3>Break</h3>  
      @for ($i = 0; $i < 10; $i++)
        @break($i == 5)
      
        <li>{{str_repeat('+', $i)}}</li>
      @endfor
      <p><b>saliste del bucle</b></p>




    <h3>Variable $loop</h3>  
    {{-- esta nos proporciona de propiedades de los bucles, como
      el indice de la iteracion actual, iteraciones faltantes, etc.      
    --}}  
      @foreach ($posts as $post)
        {{-- sólo renderizara el parrafo si estamos en el primer bucle --}}
        @if ($loop->first)
          <p>This is the first iteration. : {{ $post['title'] }}</p> 
        {{-- sólo renderizara el parrafo si estamos en el último bucle --}}
        @elseif($loop->last)
          <p>This is the last iteration. : {{ $post['title'] }}</p>  

        @else <p>This is post :  {{ $post['title'] }}</p>   
        @endif
      @endforeach

    <h3>Variable $loop en bucle anidado</h3>
      @foreach ($users as $user)
        @foreach ($user['posts'] as $post)
          @if ($loop->parent->first)
            <p>This is the first iteration of the parent loop : {{$post}} 
            </p> 
          @else <p>{{$post}}</p>
          @endif
            
        @endforeach
      @endforeach



  <h2>Directiva @ class</h2> 
  {{-- La directiva class sirve para declarar clases css a los elementos html
     esta recibe un arreglo asociativo donde las claves serán las clases css
     y los valores serán booleanos que determinaran si dicha clase css se 
     aplica o no dependiendo de si es true o false 
  --}}   
    <style>
      .color-green {
        background: green;
      }
      .color-red {
        background: red;
      }
      .color-sky-blue {
        background: skyblue;
      }
    </style>
    
    <ul>
      @foreach ($posts as $post)
        <li @class([
          'color-green' => $loop->first,
          'color-red' => $loop->last,
          'color-sky-blue' => $loop->index == floor(count($posts)/2)
        ])>
          {{$post['title']}} {{$post['content']}}
        </li>
      @endforeach
   </ul>

  
  <h2>Atributos adicionales</h2> 

    <form action="">
      <div>
        <label for="">
            <input type="checkbox" name="paises[]" id="" value="1">
            perú
        </label>
        <label for="">
            <input type="checkbox" name="paises[]" id="" @checked(true) value="2">
            chile
        </label>
        <label for="">
            <input type="checkbox" name="paises[]" id="" value="3">
            colombia
        </label>
        <label for="">
            <input type="checkbox" name="paises[]" id="" value="4">
            argentina
        </label>
      </div>

      <select name="lenguajes">
          <option value="1">
              js
          </option>
          <option  value="2" @selected(true)>
              php
          </option>
          <option  value="3">
              python
          </option>
      </select>

      <input
        type="email"
        name="email"
        @required(true)
      />
      <input
        type="text"
        name="name"
        @readonly(true)
      />


      <button @disabled(false)>enviar</button>
    </form>


  <h2>Directiva include</h2>

  {{-- podria decirse que esta directiva se podria usar para hacer compocisión 
    de vistas, muy similar a lo que se hace con react con su renderizado 
    condicional 
  --}}


  @php
      $variable_padre ='Esta es una variable que proviene del padre';
  @endphp

  @include('posts.prueba', ['variable_propia' => 'esta es una variable que se pasa como parametro'])

  {{-- se renderizara si el primer parametro es verdadero --}}
  @includeWhen(true, 'posts.prueba')
  {{-- se renderizara si el primer parametro es false --}}
  @includeUnless(false, 'posts.prueba')



</body>
</html>