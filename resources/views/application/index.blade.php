@extends('layouts.app')

@section('content')

<?php use App\Models\Application;?>

@if(Application::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('Application | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Application')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('application.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="applicationTable" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($applications) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Has Submenu') }}</th>
                    <th>{{ __('Parent App') }}</th>
                    <th>{{ __('Route') }}</th>
                    <th>{{ __('Table') }}</th>
                    <th>{{ __('Icon') }}</th>
                    <th>{{ __('Position') }}</th>
                    <th>{{ __('Task') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($applications) > 0)
                    @foreach ($applications as $application)
                    
                        <tr data-entry-id="{{ $application->id }}">
                            <td>{{ $application->id }}</td>
                            <td>{{ $application->name }}</td>
                            <td>{{ $application->status }}</td>
                            <td>{{ $application->haschild }}</td>
                            <td>{{ $application->appparent_id }}</td>
                            <td>{{ $application->approute }}</td>
                            <td>{{ $application->apptable }}</td>
                            <td>{{ $application->appicon }}</td>
                            <td>{{ $application->appposition }}</td>
                            <td>{{ $application->task }}</td>
                            <td>{!! $application->applicationUserName['name'] ?? ''!!}</td>
                            <td>{!! $application->applicationUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('application.show',[$application->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('application.edit',[$application->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('application.destroy',[$application->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('application.mass_destroy') }}';
    </script>

    <script type="text/javascript" >
        $('#applicationTable').DataTable({
            layout: {
              topStart: {
                  buttons: ['copy', 'csv', 'excel', 'print']
              }
            },
            scrollX: true,
            responsive: true,
            order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
            //columnDefs: [{ width: '2%', targets: 0 }] //the width of an column (e.g. 0 is first one)
        });
    </script>

@endsection