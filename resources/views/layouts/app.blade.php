<!DOCTYPE html>
<html lang="en" class="sir-scrollbar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Documentation' }} · Sirius Utils</title>
    <link rel="icon" href="/utils.svg">
    <script>document.documentElement.classList.toggle('dark', localStorage.theme !== 'light')</script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    {{ $slot }}
    @livewireScripts
</body>
</html>
