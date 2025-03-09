@extends('layouts.app')

@section('content')

<?php use App\Models\Application;?>

@if(Auth::user()->role_id == 1)

<?php use App\Models\Application as Application; ?>

<title>{{ __('Application | View') }}</title>

<div id="admin-sidebar-nav">

    <div class="col-2 p-2 mt-2">

        <div class="text-center fs-4"><b>{{ __('Admin | Area')}}</b></div><hr>

        <div class="text-dark p-4 shadow">

            <?php use DB as DB;
                $settingapps = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', '31')->get(); 
                //dd($settingapps);                      
            ?>
            @foreach ($settingapps as $settingapp)
                    <p><a data-bs-toggle="collapse" href="#{{ $settingapp->apptable }}" aria-expanded="false" aria-controls="{{ $settingapp->id }}">
                        <?php
                        $settingappscount = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', $settingapp->id)->orderBy('appposition', 'asc')->count();
                        ?>
                        <div class="badge bg-dark float-end"><b>{{ $settingappscount }}</b></div>
                        <i class="{{ $settingapp->appicon }}"></i>
                        <x-input-label class="sr-only" />@if($settingapp->approute)<a href="{{route ($settingapp->approute) }}"><admin_menu_text> {{ $settingapp->name }} </admin_menu_text></a>@else <admin_menu_text> {{ $settingapp->name }} </admin_menu_text> @endif
                    </a></p>
                    <div class="collapse" id="{{ $settingapp->apptable }}">
                        <?php
                        $appchildids = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', $settingapp->id)->get();  
                        //echo "$appchildids";
                        ?>
                        @foreach ($appchildids as $appchildid)
                        <div class="mb-2" style="margin-left: 30px;">
                            @if($appchildid->approute)<a href="{{route ($appchildid->approute) }}"><subadmin_menu_text> {{ $appchildid->name }} </subadmin_menu_text></a>@else <subadmin_menu_text> {{ $appchildid->name }} </subadmin_menu_text> @endif
                        </div>
                        @endforeach
                    </div>
            @endforeach
        </div>
        
    </div>
    
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('application.mass_destroy') }}';
    </script>

@endsection