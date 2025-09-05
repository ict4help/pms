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

        <!-- Check CheckInstallationMiddleware for the hereunder line -->
        {{-- Google Analytics --}}
        @if ($isInstalled && $settings && $settings->googleanalyticstatus === 'Enabled')
            {!! $settings->googleanalytic !!}
        @endif

        {{-- Menu Stylesheet --}}
        @if ($isInstalled && $settings)
            @if ($settings->menustylesheetshowstatus === 'Enabled')
                {!! $settings->menustylesheetshow !!}
            @else
                {!! $settings->menustylesheetnotshow !!}
            @endif
        @endif

    </head>

    <body id="bodypage" style="background-color:#f0f3f5;">        

        @auth
            @include('layouts.navigations')
        @else            
            @include('layouts.navigations_noauth')
        @endauth
        <br><br><br><br>
        
        <div class="container-fluid">
        
            <div class="row">                    

                <!--- Sidemenu -->

                <!-- <div class="col-sm-12 col-md-3 col-lg-3 col-xl-2 px-0 collapse collapse-horizontal show border-end" id="sidebar" style="background-color:#212e36;"> -->

                <!-- <div class="col-auto px-0 collapse collapse-horizontal show" style="background-color:#212e36;"> -->
                <div class="col-auto px-0 collapse collapse-horizontal show border-end shadow">
                    
                    <!-- Check CheckInstallationMiddleware for the hereunder line -->
                    {{-- Sidebar --}}
                    @if ($isInstalled)
                        @include('layouts.sidebarleft')
                    @endif

                </div>

                <main class="col px-4 ps-md-4 ms-2" id="content">
                <!-- <div class="col-sm-12 col-md-9 col-lg-9 col-xl-10 px-0 ps-md-4 pt-2 p-2 mt-2" style="background-color:#f0f3f5;"> -->

                    @include('partials.messagess')
                    @yield('content')

                </main>
                
            </div>

        </div>

        @include('partials.javascripts')

    </body>
</html>
