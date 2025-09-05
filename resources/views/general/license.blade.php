<div id="site-license" class="settings-panel">
    <div class="card">
        <div class="card-header">🔐 {{ __('general.License') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="siteLicense" class="form-label">{{ __('general.License') }}</label>
                    <div class="input-group">
                        <input type="text" name="license" value="{{ $setting->license }}" id="siteLicense" class="form-control" required>
                        <button type="submit" class="btn btn-outline-success">{{ __('general.Save') }}</button>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="siteLicenseServerPath" class="form-label">{{ __('general.Server_Path') }}</label>
                    <div class="input-group">
                        <input type="text" name="licenseserverpath" value="{{ $setting->licenseserverpath }}" id="siteLicenseServerPath" class="form-control" required>
                        <button type="submit" class="btn btn-outline-success">{{ __('general.Save') }}</button>
                    </div>
                </div>                       
            </form>            
            <button type="button" id="check-license-btn" class="btn btn-outline-primary">🔍 {{ __('general.Check_License') }}</button>
            <div id="license-result" class="mt-2"></div>
        </div>
    </div>
</div>