<div id="site-logs" class="generals-panel">
    <div class="card">
        <div class="card-header">{{ __('Application') }} | {{ __('Logs') }}</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="logoSite">{{ __('Logs') }}</label>
                <textarea class="form-control" id="siteLogs" rows="15" style="overflow-y: scroll;" disabled>{{ $logs }}</textarea>
            </div>                            
        </div>
    </div>
</div>