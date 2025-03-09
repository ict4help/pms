<div id="sidebar-nav">
    
    <div class="bg-dark text-light p-3">
        <h3><div class="text-center"><a href="{{ url('/dashboard') }}"><app_name_text>Allinside [PMS]<!-- {{ env('APP_NAME') }} --></app_name_text></a></div></h3>
    </div>

    <!-- <h1 class="text-center mb-4">Moving Colored Bar</h1> -->
    <div class="bar-container">
        <div class="moving-bar"></div>
    </div>

    <div class="text-light p-4">

        <?php use DB as DB;
            $settingapps = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', 0)->orderBy('appposition', 'asc')->get(); 
            //echo "$settingapps";                      
        ?>
        @foreach ($settingapps as $settingapp)
                <p><a data-bs-toggle="collapse" href="#{{ $settingapp->apptable }}" aria-expanded="false" aria-controls="{{ $settingapp->id }}">
                    <?php
                    $settingappscount = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', $settingapp->id)->orderBy('appposition', 'asc')->count();
                    ?>
                    <div class="badge bg-white float-end"><b>{{ $settingappscount }}</b></div>
                    <i class="{{ $settingapp->appicon }}"></i>
                    <x-input-label class="sr-only" />@if($settingapp->approute)<a href="{{route ($settingapp->approute) }}"><menu_text> {{ $settingapp->name }} </menu_text></a>@else <menu_text> {{ $settingapp->name }} </menu_text> @endif
                </a></p><hr>
                <div class="collapse" id="{{ $settingapp->apptable }}">
                    <?php
                    $appchildids = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', $settingapp->id)->get();  
                    //echo "$appchildids";
                    ?>
                    @foreach ($appchildids as $appchildid)
                    <div class="mb-2" style="margin-left: 30px;">
                        @if($appchildid->approute)<a href="{{route ($appchildid->approute) }}"><submenu_text> {{ $appchildid->name }} </submenu_text></a>@else <submenu_text> {{ $appchildid->name }} </submenu_text> @endif
                    </div><hr>
                    @endforeach
                </div>
        @endforeach
    </div>

</div>