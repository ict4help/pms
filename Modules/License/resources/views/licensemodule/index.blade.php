@extends('layouts.app')

@section('title', __('LicenseModule'))

@section('content')

@if(Auth::user()->role_id == 1)

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="fs-4"><b>{{ __('LicenseModule')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('licensemodule.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($licensemodules) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('License Key') }}</th>
                    <th>{{ __('Module Name') }}</th>
                    <th>{{ __('Module Version') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated by') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($licensemodules) > 0)
                    @foreach ($licensemodules as $licensemodule)
                    
                        <tr data-entry-id="{{ $licensemodule->id }}">
                            <td>{{ $licensemodule->id }}</td>
                            <td>{{ $licensemodule->license_key }}</td>
                            <td>{{ $licensemodule->module_name }}</td>
                            <td>{{ $licensemodule->module_version }}</td>
                            <td>{{ $licensemodule->status }}</td>
                            <td>{!! $licensemodule->licensemoduleUserName['name'] ?? ''!!}</td>
                            <td>{!! $licensemodule->licensemoduleUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('licensemodule.show',[$licensemodule->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('licensemodule.edit',[$licensemodule->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <a href="{{ route('licensemodule.copy', $licensemodule->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Copy')}}"><i class="bi bi-copy" onclick="return confirm('{{__('Copy Confirm')}}');"></i></a>
                                    <form method="POST" action="{{ route('licensemodule.destroy',[$licensemodule->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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
        window.route_mass_crud_entries_destroy = '{{ route('licensemodule.mass_destroy') }}';
    </script>

@endsection