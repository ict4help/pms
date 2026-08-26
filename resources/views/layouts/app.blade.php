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
        @include('partials.stylesheets')

        {{-- Menu Stylesheet --}}

        @if ($isInstalled)
            @if ($settings->showsidebar === 'YES')
                @include('partials.stylesheets_sidebar_show')
            @else
                @include('partials.stylesheets_sidebar_not_show')
            @endif
        @endif

    </head>

    <body id="bodypage" style="background-color:#f0f3f5;">        

        @if ($isInstalled)
            @auth
                @include('layouts.navigations')
            @else            
                @include('layouts.navigations_noauth')
            @endauth
        @endif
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

                <main class="col px-4 ps-md-4 ms-2 mb-4" id="content">
                <!-- <div class="col-sm-12 col-md-9 col-lg-9 col-xl-10 px-0 ps-md-4 pt-2 p-2 mt-2" style="background-color:#f0f3f5;"> -->

                    <!-- Maintenance Mode -->
                    @if(isset($appMaintenanceStatus) && $appMaintenanceStatus === 'Enabled' && Auth::check() && Auth::user()->role_id == '1')
                        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-0" style="border-radius:0;">
                            <span>
                                ⚠️ The site is currently in maintenance mode. Only SuperAdmin can access the site.
                            </span>
                            <form method="POST" action="{{ route('admin.maintenance.toggle') }}" class="mb-0 no-change-detection">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-{{ $appMaintenanceStatus === 'Enabled' ? 'danger' : 'success' }}">
                                    {{ $appMaintenanceStatus === 'Enabled' ? 'Disable Maintenance' : 'Enable Maintenance' }}
                                </button>
                            </form>
                        </div>
                    @endif
                    @include('partials.messages')
                    @yield('content')

                </main>

                <footer class="px-4 p-2 fixed-bottom" style="color: #9eaaba; background: #3F4E5E;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center menu-text">
                        <div class="text-center text-md-start">
                            <a href="{{ url('/home') }}" style="color:#9eaaba;"> Copyright &copy; {{ date('Y') }}
                                <span>{{ $settings->appname ?? '' }}</span>
                            </a>
                        </div>

                        <div class="mt-2 mt-md-0 text-center text-md-end">
                            <div class="float-end"><span id="weekday"></span> | <span id="live-clock"></span></div>
                        </div>
                    </div>
                </footer>
                
            </div>            

        </div>

        @include('partials.javascripts')

    </body>
</html>
