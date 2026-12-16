<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Training Institute' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-100 text-slate-900">
    <x-navbar />

    <main class="mx-auto w-full flex-1 px-4 py-6 sm:px-6 lg:max-w-6xl lg:px-8 lg:py-10">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>