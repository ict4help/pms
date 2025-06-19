@extends('layouts.app')

@section('content')

<?php use App\Models\EmailLog;?>

@if(EmailLog::isUser() OR EmailLog::isAdmin())

<title>{{ __('Location') }} | {{ __('View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
    <!-- <div class="row text-center" id="cron-result" style="margin-top: 10px;"></div><br> -->
    <!-- Popup modal -->
    <div id="cron-popup" style="
        display: none;
        position: fixed;
        top: 20%;
        left: 50%;
        transform: translateX(-50%);
        background: #fff;
        border: 1px solid #ccc;
        padding: 20px;
        z-index: 9999;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
        min-width: 300px;
        text-align: center;
    ">
        <div id="cron-popup-content">Running...</div>
        <button onclick="document.getElementById('cron-popup').style.display='none';" style="margin-top: 10px; background-color: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Close</button>
    </div>

    <div class="text-left fs-4"><b>🧭 {{ __('Cron Alerts') }}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <a href="{{ route('emaillog.DeleteAll') }}" class="btn btn-sm btn-danger" onclick="return confirm('{{__('Delete Confirm')}}');">{{__('Delete All')}}</a>
        <button id="run-cron-btn" class="btn btn-sm btn-primary" id="cron-result">{{ __('Run All') }}</button>
        <div class="float-end responsive-container">                   
            <button class="btn btn-sm btn-dark text-white"><a href="{{route('email_todo_alert')}}"><span class="badge"><i class="bi bi-arrow-right-short"></i></span><b class="text-white">{{ __('ToDo') }}</b></a></button>
            <button class="btn btn-sm btn-dark text-white"><a href="{{route('email_task_alert')}}"><span class="badge"><i class="bi bi-arrow-right-short"></i></span><b class="text-white">{{ __('Task') }}</b></a></button>
            <button class="btn btn-sm btn-dark text-white"><a href="{{route('email_project_alert')}}"><span class="badge"><i class="bi bi-arrow-right-short"></i></span><b class="text-white">{{ __('Project') }}</b></a></button>
            <button class="btn btn-sm btn-dark text-white"><a href="{{route('email_invoice_alert')}}"><span class="badge"><i class="bi bi-arrow-right-short"></i></span><b class="text-white">{{ __('Invoice') }}</b></a></button>&nbsp;
        </div>
    </div><hr>

    <div class="p-3">
        <table id="exampleEmailLog" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($emaillogs) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Email To') }}</th>
                    <th>{{ __('Subject') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Sent At') }}</th>
                    <th>{{ __('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($emaillogs) > 0)
                    @foreach ($emaillogs as $emaillog)
                    
                        <tr data-entry-id="{{ $emaillog->id }}">
                            <td>{{ $emaillog->id }}</td>
                            <td>{{ $emaillog->to_email }}</td>
                            <td>{{ $emaillog->subject }}</td>
                            <td>{{ $emaillog->status }}</td>
                            <td>{{ $emaillog->sent_at }}</td>
                            <td>
                                <div class="input-group">
                                    <form method="POST" action="{{ route('emaillog.destroy',[$emaillog->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                        @csrf
                                        @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                </td>
                            </div>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop

@section('javascript')
<script type="text/javascript" >

    $('#exampleEmailLog').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    // columnDefs: [{ width: '2%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script>
document.getElementById('run-cron-btn').addEventListener('click', function () {
    const token = @json($cronsecretkey);
    // const isCronEnabled = @json($cronjobstatus === 'Enabled');
    const isCronEnabled = @json(($cronjobstatus ?? '') === 'Enabled'); // We check also if cron_job_status is null 
    const popup = document.getElementById('cron-popup');
    const content = document.getElementById('cron-popup-content');

    // Show popup
    popup.style.display = 'block';

    if (!isCronEnabled) {
        content.innerHTML = `<span style="color: orange; font-size: 1.1rem;">⚠️ Cron job is disabled by admin.</span>`;
        return;
    }

    content.innerHTML = '⏳ Running cron...';

    fetch(`{{ url('/run-cron') }}?token=${encodeURIComponent(token)}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Cron failed: ' + response.statusText);
            }
            return response.text();
        })
        .then(data => {
            content.innerHTML = `<span style="color: green; font-size: 1.25rem;">✅ ${data}</span>`;
        })
        .catch(error => {
            content.innerHTML = `<span style="color: red; font-size: 1.25rem;">❌ ${error.message}</span>`;
        });
});
</script>


@endsection