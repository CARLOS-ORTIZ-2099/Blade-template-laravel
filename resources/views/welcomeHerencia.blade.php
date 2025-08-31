{{-- Herencia de plantillas Blade --}}
@extends('layout.app2')
{{-- Recalcar que en las plantillas basadas en herencia no existen los slots, tapoco se le puede pasar parametros como atributos, por ende las vistas de herencia no tiene clases correspondientes a la cual se le puedea pasar parametros en su constructor --}}

{{-- La forma de pasar valores dinamicos como "parametros"  es atraves de la directiva "@section", con el primer parametro como nombre de la variable y el segundo como valor--}}
@section('title', 'HERENCIA DE PLANTILLAS')
@section('summary', ' ------ HERENCIA DE PLANTILLAS ------')

{{-- cuando el contenido variable a pasar es muy extenso, se debe encerrar en llaves de apertura y cierre --}}
@section('content')
      <h2>Componentes de clase</h2>
      <div class="container mx-auto py-12">
        {{-- llamando a la clase componente, hacer esto es lo mismo que instanciar la clase esta ejecutara el método render y esta 
        devolvera la vista asignada. --}}
        
        
        {{-- todos aquellos parametros que se le pasen por este médio al componente alert se recibiran en el contructor de su clase correspondiente y con el mismo nombre que la propiedad pasada, esta manera de pasar parametros es útil cuando querramos pasar valores escalares--}}
        <x-alert 
            type="warning" 
            mensaje="mensaje de prueba"
            {{-- todas aquellas propieddaes que se pasen por este médio pero
              no se reciban en su clase correpondiente se guardarn en una 
              propiedad llamada attributes
            --}}
            class="mt-20"
            anonimo="este es un mensaje anonimo"
           
          >

          {{-- mandandole un parametro con nombre title al componente alert, por lo general cuando querramos pasar valores muy grandes lo ideal es hacerlo en forma de "slots nombrados", recalcar que estos parametros no pasan por la clase del componente correspondiente --}}
          <x-slot name='title'>
              este es un atributo con nombre "slot nombrado"
          </x-slot>

        

          {{-- aqui le mandamos un parametro sin nombre --}}  
            esto es un slot principal
        </x-alert>

      </div>


      {{-- aquí llamamos a un componente anonimo es decir a un componente sin clase--}}
      <h2>Componentes anónimos</h2>
      <x-container mensaje='este es un mensaje anonimo'>
          <h1>hola mudo de laravel</h1>
      </x-container>
@endsection


{{-- Directiva @push y @stack --}}

{{-- con la directiva @push apilamos elementos con el mismo identificador
     sin sobreescribir lo anteriormente insertado. 
--}}

@push('lista-paises')
    <li>perú</li>
@endpush

@push('lista-paises')
    <li>argentina</li>
@endpush

@push('lista-paises')
    <li>chile</li>
@endpush

@push('lista-paises')
    <li>uruguay</li>
@endpush




@push('js')
    <script src="modal.js"></script>
@endpush

@push('js')
    <script src="footer.js"></script>
@endpush

@push('js')
    <script src="sidebar.js"></script>
@endpush



