{{-- Componentes como plantilla --}}
 <x-AppLayout summary="PLANTILLAS DE COMPONENTES"> 

    {{-- definiendo parametro de slot nombrado --}}

    <x-slot name="title">
        PLANTILLAS DE COMPONENTES
    </x-slot>

      <h2>Componentes de clase</h2>
      <div class="container mx-auto py-12">
        {{-- llamando a la clase componente, hacer esto es lo mismo que instanciar la clase esta ejecutara el método render y esta 
        devolvera la vista asignada. --}}
        
        
        {{-- todos aquellos parametros que se le pasen como atributos al componente alert se recibiran en el contructor de su clase correspondiente y con el mismo nombre que la propiedad pasada, esta manera de pasar parametros es útil cuando querramos pasar valores escalares--}}
        <x-alert 
            type="warning" 
            mensaje="mensaje de prueba"
            {{-- todas aquellas propiedades que se pasen por este médio pero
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
      
    
</x-AppLayout>  

