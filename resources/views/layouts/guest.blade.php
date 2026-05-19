<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chat Aplication</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex items-center justify-center bg-blue-100 p-4">
        <div class="w-full sm:max-w-md bg-white rounded-xl shadow-lg p-8">
            {{ $slot }}
        </div>
    </div>
</body>
</html>