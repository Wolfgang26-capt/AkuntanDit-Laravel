<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'AkuntanDit')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <main class="flex min-h-screen items-center justify-center bg-gradient-to-b from-[#0b1c2d] to-[#0f2942] px-5 py-10">

        @yield('content')

    </main>

</body>

</html>
