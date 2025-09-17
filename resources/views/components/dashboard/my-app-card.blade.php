<div class="col-sm-4">
    <div class="card shadow p-4 mb-4 rounded border-left-primary">
        <div>
            {{ $myapp->name }}
            <span class="float-end">
                Write: {{ $myapp->app_write }} | Read: {{ $myapp->app_read }}
            </span>
        </div>
        <hr>
        @if ($myapp->approute)
            <a href="{{ route($myapp->approute) }}" class="text-center">
                <i class="{{ $myapp->appicon }} fs-1"></i>
            </a>
        @else
            <i class="{{ $myapp->appicon }} text-center fs-1"></i>
        @endif
    </div>
</div>
