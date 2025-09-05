<div id="setting-updates" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Updates') }} | {{ __('general.Logs') }}
            <label class="form-label float-end">
                {{ __('general.App_Version') }}: {{ $appversion }}
            </label><hr>
            @php
                $currentVersion = \App\Helpers\AppVersionHelper::getAppVersion();
                $updateCheck  = \App\Helpers\AppVersionHelper::getRemoteVersion();
            @endphp

            @if ($updateCheck['latest_version'] > $updateCheck['client_version'])
                <div class="alert alert-info text-center">
                    <strong>{{ __('general.New_Update_Available') }} (v{{ $updateCheck['latest_version'] }})</strong><br>
                    <a href="{{ route('update.download') }}" class="btn btn-primary mt-2">
                        {{ __('general.Download_Update_ZIP') }}
                    </a>
                </div>
            @endif           
        </div>
        <div class="card-body">
            <form enctype="multipart/form-data" action="{{ route('update.import') }}" method="POST" class="mt-2 no-change-detection">
                @csrf
                <div class="mb-3">
                    <label for="update_file" class="form-label">{{ __('general.Upload_ZIP') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Update_Information') }}"></i></span>
                    <div class="input-group">
                        <input type="file" name="update_file" id="update_file" class="form-control" accept=".zip" required>
                        <button type="submit" class="btn btn-outline-success" onclick="return confirm('{{__('general.Upload_Confirm')}}');">⬆️ {{ __('general.Import') }}</button>
                    </div>
                </div>                
            </form>
            @foreach($updatelogs as $updatelog)
                <div>{{ $updatelog }}</div>
            @endforeach
        </div>
    </div>
</div>