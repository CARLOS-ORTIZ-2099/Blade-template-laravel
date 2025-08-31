<div class="{{$type}}" role="alert">
    <span class="font-medium">Info alert!</span> 
    Change a few things up and try submitting again.
    {{-- esto es un parametro nombrado--}}
    <p>{{$title}}</p>
    <p>{{$mensaje}}</p>
    
    
    {{-- aqui se alamacenan todos aquellos parametros sin nombre --}}
    <p>{{$slot}}</p>

    {{-- propiedades que no se reciben en la clase del componente --}}
    <p>{{$attributes}}</p>
</div>

{{-- aqui hacemos que los valores de la variable attributes se asignen como 
     atributos validos para el componente, por ende todos ellos tiene que ser
     atributos validos como clases css, ids, src, etc.
     Al hacer merge decimo que fusiones aquellas propiedad llamada class con el valor de la variable $type 
--}}
<div {{$attributes->merge(
      [
        'class' => $type,
      ]
      )}} 
    role="alert"
    
    >
    <span class="font-medium">Info alert!</span> 
    Change a few things up and try submitting again.
    {{-- esto es un parametro nombrado--}}
    <p>{{$title}}</p>
    <p>{{$mensaje}}</p>
    
    
    {{-- aqui se alamacenan todos aquellos parametros sin nombre --}}
    <p>{{$slot}}</p>

    {{-- propiedades que no se reciben en la clase del componente --}}
    <p>{{$attributes}}</p>
</div>