<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Presto.it' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@700&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100">
    <x-layouts.navbar></x-layouts.navbar>

    <main class="flex-grow-1">

        <x-layouts.alerts_session />


        {{ $slot }}

    </main>

    <x-layouts.footer />

    <div class="d-flex position-fixed align-items-center gap-2 help-button" style="bottom: 1rem; right:1rem">

        <span class="help-text text-white p-2 rounded fs-6 nowrap bg-success">Hai bisogno di aiuto?</span>

        <a href="{{ route('assistance') }}" class="btn btn-primary rounded-circle shadow d-flex align-items-center justify-content-center"
            style="width: 60px; height: 60px; bottom: 1rem; right: 1rem;">
            <i class="bi bi-robot fs-4"></i>
        </a>
    </div>


</body>

</html>
