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

        <!-- Google Analytic Scripts -->
        <?php
            use App\Models\General;
        ?>
        
        <?php
            if(Schema::hasTable('generals')){                    
                $checkGoogleStatus = General::orderBy('id', 'desc')->value('googleanalyticstatus');
                $googleAnalytic = General::orderBy('id', 'desc')->value('googleanalytic');

                if ($checkGoogleStatus == 'Enabled') {
                    echo($googleAnalytic);
                }else{}
            }else{}
        ?>

        <!-- Scripts -->
        @include('partials.stylesheets')

        <?php
            if(Schema::hasTable('generals')){                    
                $checkMenuStatus = General::orderBy('id', 'desc')->value('menustylesheetshowstatus');
                $menuStylesheetShow = General::orderBy('id', 'desc')->value('menustylesheetshow');
                $menuStylesheetNotShow = General::orderBy('id', 'desc')->value('menustylesheetnotshow');
                //dd($menuStylesheetShow);

                if ($checkMenuStatus == 'Enabled') {
                    echo($menuStylesheetShow);
                }else{
                    echo($menuStylesheetNotShow);
                }
            }else{}
        ?>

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

                <div class="col-auto px-0 collapse collapse-horizontal show p-1" style="background-color:#212e36;">
                
                    @include('layouts.sidebarleft')

                </div>

                <main class="col px-0 ps-md-4 pt-2 p-2 mt-2" id="content">
                <!-- <div class="col-sm-12 col-md-9 col-lg-9 col-xl-10 px-0 ps-md-4 pt-2 p-2 mt-2" style="background-color:#f0f3f5;"> -->

                    @include('partials.messagess')
                    @yield('content')

                </main>
                
            </div>

        </div>

        @include('partials.javascripts')

    </body>
</html>
