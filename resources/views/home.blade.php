<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home page</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <link rel="stylesheet" href="../../css/app.css"> --}}
</head>
<body>
    <h1>This is homepage</h1>
    <div x-data="counter">
        <p>This is <h1 class="text-white" x-text="name"></h1></p>
        <h1>Count : <span x-text="count"></span></h1>
        <button x-on:click="count++">+</button>
    </div>
</body>
</html>

