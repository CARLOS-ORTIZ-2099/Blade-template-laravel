<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>{{$title}}</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body style="background: skyblue">
  <h1>-----{{$summary}}----</h1>
 
  {{$slot}}

  @php
      $array =[
        "name" => 'maria',
        "address" => 'city center'
      ];
  @endphp

<script>
    var app = {{ Js::from($array) }};
    console.log(app);
    
</script>
</body>
</html>