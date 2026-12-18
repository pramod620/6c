
@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }} | Training Institute</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    <x-navbar />

    <main class="mx-auto min-h-[75vh] w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <x-alert />

        {{ $slot }}

    </main>

    <x-footer />

</body>
</html>
