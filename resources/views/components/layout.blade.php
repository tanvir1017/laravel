<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Layout</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    <h1>Hey we are under layout</h1>
    <hr>
    <br>
    <br>
    <br>

    @session("message")
    <div class="success-message">
        {{ session('message') }}
    </div>
    @endsession
    {{ $slot }}

</body>
</html>