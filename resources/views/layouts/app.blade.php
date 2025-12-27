<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="{{ asset('img/logoaja.png') }}" type="image/x-icon">
        <title>{{ $title ?? config('app.name') }}</title>
        @vite('../../resources/css/app.css')
        @livewireStyles
    </head>
    <body>
        <x-dashboard>
            @if (isset($title))
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">
                            {{ $title }}
                        </h1>
                        <div class="h-1 w-12 bg-orange-500 rounded-full mt-2"></div>
                    </div>
                @endif
            {{ $slot }}
        </x-dashboard>
        @livewireScripts
    </body>
</html>
