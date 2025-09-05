@extends('layouts.app')

@section('content')

<?php use App\Models\License;?>

@if(License::isUser())

<title>{{ __('License | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('License')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('license.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($licenses) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('License Key') }}</th>
                    <th>{{ __('App Version') }}</th>
                    <th>{{ __('Client Domain') }}</th>
                    <th>{{ __('Client Name') }}</th>
                    <th>{{ __('License End-Date') }}</th>
                    <th>{{ __('License Status') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated by') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($licenses) > 0)
                    @foreach ($licenses as $license)
                    
                        <tr data-entry-id="{{ $license->id }}">
                            <td>{{ $license->id }}</td>
                            <td>{{ $license->license_key }}</td>
                            <td>{{ $license->app_version }}</td>
                            <td>{{ $license->domain }}</td>
                            <td>{{ $license->client }}</td>
                            <td>{{ $license->end_date }}</td>
                            <td>{{ $license->status }}</td>
                            <td>{!! $license->licenseUserName['name'] ?? ''!!}</td>
                            <td>{!! $license->licenseUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('license.show',[$license->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('license.edit',[$license->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <a href="{{ route('license.copy', $license->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Copy')}}"><i class="bi bi-copy" onclick="return confirm('{{__('Copy Confirm')}}');"></i></a>
                                    <form method="POST" action="{{ route('license.destroy',[$license->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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
        window.route_mass_crud_entries_destroy = '{{ route('license.mass_destroy') }}';
    </script>

@endsection