<div id="sidebar-nav" class="collapse">
    <div class="p-3">
        <h3>
            <div class="text-center">
                <a href="{{ url('/dashboard') }}">
                @if(Schema::hasTable('generals'))                 
                    <app_name_text>{{ $general->appname ?? '' }}</app_name_text>
                @endif
                </a>
            </div>
        </h3>
    </div>

    <div class="bar-container">
        <div class="moving-bar"></div>
    </div>

    <div class="p-4">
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
                $appchildids = DB::table('applications')->where('status', 'Enabled')->where('appparent_id', $settingapp->id)->orderBy($general->ordersubmenuby ?? '', $general->ordersubmenuas ?? '')->get();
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
        @if($general?->isEnabled('showdoc') && $general?->isEnabled('showdescr'))
            <a href="{{url('documentation')}}">Documentation</a>        
            <p><a href="{{url('description')}}">Description</a><hr>
        @elseif($general?->isEnabled('showdoc'))
            <a href="{{url('documentation')}}">Documentation</a><hr>
        @elseif($general?->isEnabled('showdescr'))
            <a href="{{url('description')}}">Description</a><hr>
        @else
        @endif
        <div class="text-center text-secondary" id="weekday"></div>
        <div class="text-center text-secondary" id="live-clock"></div><hr>
        <div class="text-center"><a href="{{url('/home')}}">Copyright &copy; {{ date('Y') }} <p>{{ $general->appname ?? '' }}</p></a></div><hr>
    </div>
</div>
