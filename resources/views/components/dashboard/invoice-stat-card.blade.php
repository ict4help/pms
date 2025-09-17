@props(['invoices'])

<div class="row">
    @foreach($invoices['statuses'] as $status)
        <div class="col-sm-12 col-md-4">
            <div class="shadow rounded p-4 mb-4 bg-{{ $status['color'] }}" style="border-left: 20px solid darkgoldenrod;">
                <a href="{{ route($invoices['route']) }}" class="text-dark">
                    {{ $status['label'] }}
                    <span class="float-end">{{ $status['count'] }}/{{ $invoices['total'] }}</span>
                </a>
                <hr>
                <div class="progress" style="height: 5px;">
                    <div class="progress-bar bg-{{ $status['preogressbarcolor'] }}"
                         style="width: {{ $status['percentage'] }}%">
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
