<div id="site-license" class="generals-panel">
    <div class="card">
        <div class="card-header">🔐 {{ __('License') }} | {{ __('Setting') }}</div>
        <div class="card-body">
            <form enctype="multipart/form-data" method="POST" action="{{ route('general.update', $general->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="siteLicense" class="form-label">{{ __('License') }}</label>
                    <div class="input-group">
                        <input type="text" name="license" value="{{ $general->license }}" id="siteLicense" class="form-control" required>
                        <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="siteLicenseServerPath" class="form-label">{{ __('Server Path') }}</label>
                    <div class="input-group">
                        <input type="text" name="licenseserverpath" value="{{ $general->licenseserverpath }}" id="siteLicenseServerPath" class="form-control" required>
                        <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                    </div>
                </div>                       
            </form>            
            <button type="button" id="check-license-btn" class="btn btn-outline-primary">🔍 {{ __('Check License') }}</button>
            <div id="license-result" class="mt-2"></div>
        </div>
    </div>
</div>