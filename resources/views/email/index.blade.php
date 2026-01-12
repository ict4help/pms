@extends('layouts.app')

@section('title', __('EmailLog'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\EmailLog::class))

<div class="shadow p-3 text-start">
    
    <div class="fs-4"><b>🧭 {{ __('EmailLog') }}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <a href="{{ route('emaillog.DeleteAll') }}" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('Delete All Email Logs.') }}" data-bs-custom-class="custom-tooltip" onclick="return confirm('{{__('Delete Confirm')}}');">{{__('Delete Logs ')}}</a>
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
                    <th>{{ __('App Created By') }}</th>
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
                            <td>{!! $emaillog->emaillogUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <form method="POST" action="{{ route('emaillog.destroy',[$emaillog->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                        @csrf
                                        @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                </div>
                            </td>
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

@endsection