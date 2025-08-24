<!-- <a href="#" data-bs-target="#sidebar-nav" data-bs-toggle="collapse" class="p-2">
    <i class="bi bi-list bi-lg py-2 p-2"></i> Menu
</a> -->
<!-- <h4><a href="#" data-bs-target="#sidebar-nav" data-bs-toggle="collapse" class="p-2 text-decoration-none align-middle"><i class="bi bi-list bi-lg py-2 p-1"></i>Menu</a></h4> -->

<?php 
    use App\Models\General as General;
    use DB as DB;
?>
<?php    
    $settingapps = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', 'N/A')->orderBy('appposition', 'asc')->get();
    if(Schema::hasTable('generals')){
        $settingappname = General::orderBy('id', 'asc')->value('appname');
        $sitepath = General::orderBy('id', 'asc')->value('sitepath');
        $appname = General::orderBy('id', 'asc')->value('appname');
        $showdocstatus = General::orderBy('id', 'asc')->value('showdoc');
        $showdescrstatus = General::orderBy('id', 'asc')->value('showdescr');
    }
?>

<div id="sidebar-nav" class="collapse">
    <div class="bg-dark text-light p-3">
        <h3>
            <div class="text-center">
                <a href="{{ url('/dashboard') }}">
                @if(Schema::hasTable('generals'))                 
                    <app_name_text>{{$settingappname}}</app_name_text>
                @endif
                </a>
            </div>
        </h3>
    </div>

    <div class="bar-container">
        <div class="moving-bar"></div>
    </div>

    <div class="text-light p-4">
        @foreach ($settingapps as $settingapp)
            <?php
            $settingappscount = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', $settingapp->id)->count();
            ?>
            <p>
                <a data-bs-toggle="collapse" href="#{{ $settingapp->apptable }}" aria-expanded="false" aria-controls="{{ $settingapp->id }}">
                    <div class="badge bg-white float-end"><b>{{ $settingappscount }}</b></div>
                    <i class="{{ $settingapp->appicon }}"></i>
                    <x-input-label class="sr-only" />
                    @if(Route::has($settingapp->approute))
                        <a href="{{route ($settingapp->approute) }}" class="menu-item">
                            <menu_text>{{ $settingapp->name }}</menu_text>
                        </a>
                    @else 
                        <menu_text>{{ $settingapp->name }}</menu_text>
                    @endif
                </a>
            </p>
            <hr>
            <div class="collapse" id="{{ $settingapp->apptable }}">
                <?php
                $appchildids = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', $settingapp->id)->orderBy('appposition', 'asc')->get();
                ?>
                @foreach ($appchildids as $appchildid)
                <div class="mb-2" style="margin-left: 30px;">
                    @if(Route::has($appchildid->approute))
                        <a href="{{route ($appchildid->approute) }}" class="menu-item">
                            <submenu_text>{{ $appchildid->name }}</submenu_text>
                        </a>
                    @else
                        <submenu_text>{{ $appchildid->name }}</submenu_text>
                    @endif
                </div>
                <hr>
                @endforeach
            </div>
        @endforeach
        @if(Schema::hasTable('generals') AND $showdocstatus == 'YES' AND $showdescrstatus == 'YES')
            <a href="{{url('documentation')}}">Documentation</a>        
            <p><a href="{{url('description')}}">Description</a>
            <hr><div class="text-center"><a href="{{$sitepath}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
        @elseif(Schema::hasTable('generals') AND $showdocstatus == 'YES' AND $showdescrstatus == 'NO')
            <a href="{{url('documentation')}}">Documentation</a>
            <hr><div class="text-center"><a href="{{$sitepath}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
        @elseif(Schema::hasTable('generals') AND $showdocstatus == 'NO' AND $showdescrstatus == 'YES')
            <a href="{{url('description')}}">Description</a>
            <hr><div class="text-center"><a href="{{$sitepath}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
        @else 
            <hr><div class="text-center"><a href="{{$sitepath}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
        @endif
        <hr><div class="text-center">{{date(NOW())}}</div>
    </div>
</div>
