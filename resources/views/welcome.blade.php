<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', '') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @include('partials.stylesheets')

    </head>

    <body>

        <div class="wrapper">
        
            @include('layouts.navigations')
            
            <div class="row" style="width:100%">

                <!--- Sidemenu -->
                    @include('layouts.sidebarleft')

                <div class="col-sm-12 col-md-10 col-lg-10 col-xl-10">
                    <div class="p-3 border bg-light">
                        @yield('content')
                    </div>
                </div>
            </div>
        
            @include('partials.javascripts')

        </div>

    </body>
</html>
