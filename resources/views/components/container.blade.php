{{-- los parametros que reciba el componente anonimo se recibiran por medio de la directiva props --}}
@props(['mensaje' => 'sin mensaje'])

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  {{$slot}}
  <p>{{$mensaje}}</p>
</div>