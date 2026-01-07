<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Presto.it' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <x-layouts.navbar></x-layouts.navbar>

    <main>

            <x-layouts.alerts_session />
            {{ $slot }}

    </main>

    <x-layouts.footer />
</body>

</html>
