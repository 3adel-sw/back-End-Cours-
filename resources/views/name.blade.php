<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.15.4/dist/cdn.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
      @theme {
        --color-clifford: #da373d;
      }
    </style>
</head>
<body class=" flex justify-center align-center self-center text-center items-center flex-col">
    @if ($value > 20)
    <div class=" bg-orange-500">
        <h1>Value is greater than 20</h1>
    </div>
    @elseif($value > 10)
    <div class=" bg-green-500">
        <h1>Value is greater than 10</h1>
    </div>
    @else
    <div class=" bg-red-500">
        <h1>Value is less than 10</h1>
    </div>
    @endif ()
<h1>Name: {{ $renderedName }}</h1>
</body>
</html>
