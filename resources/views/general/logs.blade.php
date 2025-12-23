<div id="site-logs" class="generals-panel">
    <div class="card">
        <div class="card-header">
            {{ __('Application') }} | {{ __('Logs') }}
            <form action="{{ route('update.cleanup') }}" method="POST" style="display: inline;" class="no-change-detection" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                @csrf
                <i class="bi bi-arrow-right-circle"></i>                
                <button type="submit" class="btn btn-sm btn-danger">
                    {{ __('Cleanup Logs') }}
                </button>
            </form>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="logoSite">{{ __('Logs') }}</label>
                <textarea class="form-control" id="siteLogs" rows="15" style="overflow-y: scroll;" disabled>{{ $logs }}</textarea>
            </div>                            
        </div>
    </div>
</div>