<div class="row p-3">
    <div class="col-md-6">                
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card text-start p-2">                        
                    <label class="input-group mb-2" for="appName">{{ __('Application Name') }}</label>
                    <input type="text" name="appname" value="{{ $general->appname }}" id="appName" class="form-control" aria-label="appName" required="true">
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="AppMaintenance">{{ __('App Maintenance Mode') }}</label>
                    @if(Auth::user()->role_id == '1')
                    <select class="form-select" name="appstatus" id="AppMaintenance" required>
                        @php
                            $status1 = ['Enabled', 'Disabled'];
                        @endphp
                        @foreach ($status1 as $status)
                            <option value="{{ $status }}" {{ $general->appstatus === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach            
                    </select>
                    @else
                        <input type="text" name="appstatus" id="AppMaintenance" value="{{ $general->appstatus }}" class="form-control" aria-label="AppMaintenance" readonly>
                    @endif
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">                        
                    <label class="input-group mb-2" for="sitePath">{{ __('Site Path') }}</label>
                    <input type="text" name="sitepath" value="{{ $general->sitepath }}" id="sitePath" class="form-control" aria-label="sitePath" required="true">
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="recaptchaStatus">{{ __('Recaptcha Status') }}</label>
                    @if(Auth::user()->role_id == '1')
                    <select class="form-select" name="recaptchastatus" id="recaptchaStatus" required>
                        @php
                            $status1 = ['Enabled', 'Disabled'];
                        @endphp
                        @foreach ($status1 as $status)
                            <option value="{{ $status }}" {{ $general->recaptchastatus === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach            
                    </select>
                    @else
                        <input type="text" name="recaptchastatus" id="recaptchaStatus" value="{{ $general->recaptchastatus }}" class="form-control" aria-label="recaptchaStatus" readonly>
                    @endif
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="showRegPage">{{ __('Show Registration Page') }}</label>
                    <select class="form-select" name="showregpage" id="showRegPage" aria-label="showRegPage" readonly>
                        @php
                            $showregpage2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showregpage2 as $showregpage1)
                            <option value="{{ $showregpage1 }}" {{ $general->showregpage === $showregpage1 ? 'selected' : '' }}>
                                {{ __($showregpage1) }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="imgHeight">{{ __('Logo Height (px)') }}</label>
                    <input type="text" name="imgheight" value="{{ $general->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight" required="true">
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="imgWidth">{{ __('Logo Width (px)') }}</label>
                    <input type="text" name="imgwidth" value="{{ $general->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth" required="true">
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="showDoc">{{ __('Show Documentation') }}</label>
                    <select class="form-select" name="showdoc" id="showDoc" aria-label="showDoc" readonly>
                        @php
                            $showdoc2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showdoc2 as $showdoc1)
                            <option value="{{ $showdoc1 }}" {{ $general->showdoc === $showdoc1 ? 'selected' : '' }}>
                                {{ __($showdoc1) }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="showDescr">{{ __('Show Description') }}</label>
                    <select class="form-select" name="showdescr" id="showDescr" aria-label="showDescr" readonly>
                        @php
                            $showdescr2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showdescr2 as $showdescr1)
                            <option value="{{ $showdescr1 }}" {{ $general->showdescr === $showdescr1 ? 'selected' : '' }}>
                                {{ __($showdescr1) }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="orderSubmenuBy">{{ __('Arrange Submenu By') }}</label>
                    <select class="form-select" name="ordersubmenuby" id="orderSubmenuBy" aria-label="orderSubmenuBy" readonly>
                        @php
                            $ordersubmenuby1 = ['name', 'appposition'];
                        @endphp
                        @foreach ($ordersubmenuby1 as $ordersubmenuby)
                            <option value="{{ $ordersubmenuby }}" {{ $general->ordersubmenuby === $ordersubmenuby ? 'selected' : '' }}>
                                {{ __($ordersubmenuby) }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card text-start p-2">
                    <label class="input-group mb-2" for="orderSubmenuAs">{{ __('Arrange Submenu As') }}</label>
                    <select class="form-select" name="ordersubmenuas" id="orderSubmenuAs" aria-label="orderSubmenuAs" readonly>
                        @php
                            $ordersubmenuas1 = ['asc', 'desc'];
                        @endphp
                        @foreach ($ordersubmenuas1 as $ordersubmenuas)
                            <option value="{{ $ordersubmenuas }}" {{ $general->ordersubmenuas === $ordersubmenuas ? 'selected' : '' }}>
                                {{ __($ordersubmenuas) }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- {{ __('general.Menu Show Stylesheet') }} -->
    <div class="col-sm-6">
        <div class="card text-start p-2">
            <div class="input-group">
                <label class="input-group-text text-success" for="menuStylesheetShowStatus">{{ __('Show Sidebar Menu & Stylesheet') }}</label>
                <select class="form-select" name="menustylesheetshowstatus" id="menuStylesheetShowStatus" aria-label="menuStylesheetShowStatus" required>
                    @php
                        $status1 = ['Enabled', 'Disabled'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $general->menustylesheetshowstatus === $status ? 'selected' : '' }}>
                            {{ __($status) }}
                        </option>
                    @endforeach            
                </select>
            </div>
            <label class="input-group-text text-success" for="menuStylesheetShow">{{ __('Menu Stylesheet Code') }}</label>
            @if($general->menustylesheetshowstatus == 'Enabled')
            <textarea type="textarea" name="menustylesheetshow" id="menuStylesheetShow" rows="22" class="form-control" aria-label="menuStylesheetShow" readonly>{{ $general->menustylesheetshow }}</textarea>
            @else
            <textarea type="textarea" name="menustylesheetnotshow" id="menuStylesheetNotShow" rows="22" class="form-control" aria-label="menuStylesheetNotShow" readonly="true">{{ $general->menustylesheetnotshow }}</textarea>
            @endif
        </div>
    </div>
</div>