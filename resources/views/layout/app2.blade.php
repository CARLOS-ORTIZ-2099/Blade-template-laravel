<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>@yield('title')</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body style="background: tomato">
 
  {{-- con la directiva yield renderizamos el contenido dinamico, por medio del nombre definido para estos --}}

  <h1>@yield('summary')</h1>
  @yield('content')

  {{-- Directiva @push y @stack --}}
  {{-- con stack declaramos un espacio donde cada elemento con el mismo 
       identificador se va a apilar sobre otro, si usaramos la directiva @yield este contenido no se podría apilar
  --}}
<h1> Directiva @ push y @ stack</h1>
  @stack('lista-paises')

  @stack('js')
</body>
</html>