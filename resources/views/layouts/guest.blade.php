<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- <title>{{ config('app.name', '') }}</title> -->
        <title>@yield('title', config('app.name'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <link rel="shortcut icon" href="{{ asset('public') }}/favicon.ico" type="image/x-icon">
        <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
        <link rel="stylesheet" href="{{ url('public/quickadmin/bootstrap-5.2.3-dist/css') }}/bootstrap.min.css"/>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"/>

        <script src="{{ url('public/quickadmin/bootstrap-5.2.3-dist/js') }}/bootstrap.bundle.min.js"></script>
        <script type="text/javascript">
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
        </script>
        <!-- Bootstrap 5.3 JavaScript Bundle for Popover-->
        <!-- <script src="{{ url('public/quickadmin/js') }}/popper.min.js"></script> -->
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
                var popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
            });
        </script>
        
    </head>
    <body>
        @include('partials.messagess')
        @yield('content')
        @include('partials.javascripts')
    </body>
</html>
