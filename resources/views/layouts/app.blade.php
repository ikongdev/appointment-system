<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>BEAUTÈ LOUNGE</title>
        <link rel="icon" type="image/svg" href="images/flower-logo.svg">
        <link rel="icon" type="image/svg" href="../images/flower-logo.svg">
        <link rel="icon" type="image/svg" href="../../images/flower-logo.svg">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
    </head>
    <body class="font-sans antialiased text-[#5a0a0a]">
        <div class="min-h-screen bg-gradient-to-b from-[#e7d4d8] to-[#fd89a6]">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="bg-white/55 backdrop-blur border-b border-white/60">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>