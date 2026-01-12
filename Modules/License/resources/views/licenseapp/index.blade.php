@extends('layouts.app')

@section('title', __('LicenseApp'))

@section('content')

@if(Auth::user()->role_id == 1)

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="fs-4"><b>{{ __('LicenseApp')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('licenseapp.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($licenseapps) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('LicenseApp Key') }}</th>
                    <th>{{ __('App Version') }}</th>
                    <th>{{ __('Client Domain') }}</th>
                    <th>{{ __('Client Name') }}</th>
                    <th>{{ __('LicenseApp End-Date') }}</th>
                    <th>{{ __('LicenseApp Status') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated by') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($licenseapps) > 0)
                    @foreach ($licenseapps as $licenseapp)
                    
                        <tr data-entry-id="{{ $licenseapp->id }}">
                            <td>{{ $licenseapp->id }}</td>
                            <td>{{ $licenseapp->license_key }}</td>
                            <td>{{ $licenseapp->app_version }}</td>
                            <td>{{ $licenseapp->domain }}</td>
                            <td>{{ $licenseapp->client }}</td>
                            <td>{{ $licenseapp->end_date }}</td>
                            <td>{{ $licenseapp->status }}</td>
                            <td>{!! $licenseapp->licenseappUserName['name'] ?? ''!!}</td>
                            <td>{!! $licenseapp->licenseappUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('licenseapp.show',[$licenseapp->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('licenseapp.edit',[$licenseapp->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <a href="{{ route('licenseapp.copy', $licenseapp->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Copy')}}"><i class="bi bi-copy" onclick="return confirm('{{__('Copy Confirm')}}');"></i></a>
                                    <form method="POST" action="{{ route('licenseapp.destroy',[$licenseapp->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('licenseapp.mass_destroy') }}';
    </script>

@endsection