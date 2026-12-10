<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-vh-100">
        <div class="app-shell d-flex flex-column min-vh-100">
            @include('template.header')
            <main class="flex-grow-1">
                <div class="container py-4">
                    @yield('content')
                </div>
            </main>
            @include('template.footer')
        </div>
    </body>
</html>
