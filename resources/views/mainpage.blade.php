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

        <hr style="height:25px;border-width:0;color:gray;background-color:gray">
        <div class="container-fluid bg-dark">
            <div class="row shadow-lg">
                <div class="col-sm-8">
                    <img src="{{ route('getBackgroundImage', 'technology_1280.jpg') }}">
                </div>
                <div class="col-sm-4">
                    <!-- <hr style="height:25px;border-width:0;color:gray;background-color:gray"> -->             
                    <h1 class="text-center text-white p-4">Project Management System</h1>
                    <!-- <hr style="height:25px;border-width:0;color:gray;background-color:gray">  -->                
                    <a href="{{ route('login') }}" type="button" class="btn btn-sm btn-success">Check it out!</a>
                    <!-- <hr style="height: 25px; color: white;"> -->
                    <!-- <hr style="height:25px;border-width:0;color:gray;background-color:gray"> -->
                    <img class="position-absolute top-50 start-100 translate-middle" style="height: 450px; width: 350px;" src="{{ route('getIcon', 'digital_product_design.png') }}">
                </div>
            </div>
            <!-- <div class="row shadow-lg p-3 mb-5 bg-body" style="height: 6rem;">
                <img class="img-fluid rounded mx-auto mb-2 d-block" src="{{ route('getIcon', 'php_icon_1.png') }}" style="width: 350px; height: 175px;">
                <img class="img-fluid rounded mx-auto mb-2 d-block" src="{{ route('getIcon', 'php_icon_1.png') }}" style="width: 350px; height: 175px;">
                <img class="img-fluid rounded mx-auto mb-2 d-block" src="{{ route('getIcon', 'php_icon_1.png') }}" style="width: 350px; height: 175px;">
                <img class="img-fluid rounded mx-auto mb-2 d-block" src="{{ route('getIcon', 'php_icon_1.png') }}" style="width: 350px; height: 175px;">
                <img class="img-fluid rounded mx-auto mb-2 d-block" src="{{ route('getIcon', 'php_icon_1.png') }}" style="width: 350px; height: 175px;">
            </div> -->
        </div>

    </body>
</html>
