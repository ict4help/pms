<div id="sidebar-nav" class="collapse">
    <div class="p-3">
        <h3>
            <div class="text-center">
                <a href="{{ url('/dashboard') }}">               
                    <app_name_text>{{ $settings->appname ?? '' }}</app_name_text>
                </a>
            </div>
        </h3>
    </div>

    <div class="bar-container">
        <div class="moving-bar"></div>
    </div>

    <div class="p-4">
        @foreach ($sidebarApps as $sidebarApp)
            @php
            $appscount = App\Models\Application::where('status', 'Enabled')->where('appparent_id', $sidebarApp->id)->count();
            @endphp
            <p>
                <a data-bs-toggle="collapse" href="#{{ $sidebarApp->apptable }}" aria-expanded="false" aria-controls="{{ $sidebarApp->id }}">
                    <div class="badge bg-white float-end"><b>{{ $appscount }}</b></div>
                    <i class="{{ $sidebarApp->appicon }}"></i>
                    <x-input-label class="sr-only" />
                    @if(Route::has($sidebarApp->approute))
                        <a href="{{route ($sidebarApp->approute) }}" class="menu-item">
                            <menu_text>{{ $sidebarApp->name }}</menu_text>
                        </a>
                    @else 
                        <menu_text>{{ $sidebarApp->name }}</menu_text>
                    @endif
                </a>
            </p>
            <hr>
            <div class="collapse" id="{{ $sidebarApp->apptable }}">
                @php
                $appchildids = App\Models\Application::where('status', 'Enabled')->where('appparent_id', $sidebarApp->id)->orderBy($settings->ordersubmenuby ?? '', $settings->ordersubmenuas ?? '')->get();
                @endphp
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
        @if($settings?->isEnabled('showdoc') && $settings?->isEnabled('showdescr'))
            <a href="{{url('description')}}">Description</a>        
            <p><a href="{{url('documentation')}}">Documentation</a><hr>
        @elseif($settings?->isEnabled('showdoc'))
            <a href="{{url('documentation')}}">Documentation</a><hr>
        @elseif($settings?->isEnabled('showdescr'))
            <a href="{{url('description')}}">Description</a><hr>
        @else
        @endif
    </div>
</div>
