<div class="col-sm-12 col-md-4 col-lg-3">
    <div class="card shadow p-4 mb-4 rounded" style="border-left: 10px solid darkmagenta;">
        
        {{-- Title & total --}}
        <div class="fw-bold">
            {{ __($title) }}
            @if($total !== null)
                <span class="float-end">{{ $total }}</span>
            @endif
        </div>

        {{-- Icon / Link --}}
        @if($route)
            <a href="{{ route($route) }}" class="text-center d-block my-2">
                <i class="bi {{ $icon ?? 'bi-circle' }} fs-1"></i>
            </a>
        @endif

        <hr>

        {{-- Case 1: Active / Inactive (users, customers, etc.) --}}
        @if(isset($active) && isset($inactive))
            <div class="text-success">
                {{ __('Active') }} <span class="float-end">{{ $active }}</span>
            </div><hr>
            <div class="text-danger">
                {{ __('Inactive') }} <span class="float-end">{{ $inactive }}</span>
            </div>
        @endif

        {{-- Case 2: Status breakdown with progress bars (invoices, projects, etc.) --}}
        @if(!empty($statuses))
            <div class="row">
                @foreach($statuses as $status)
                    <div class="col-12 mb-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold text-{{ $status['color'] }}">
                                {{ __($status['label']) }}
                            </span>
                            <span>{{ $status['count'] }}/{{ $total }}</span>
                        </div>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar bg-{{ $status['color'] }}" 
                                style="width: {{ $status['percentage'] }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
