@extends('layouts.app')

@section('content')

<?php use App\Models\MCV;?>

@if(Auth::user()->role_id == 1)

<title>{{ __('MCV | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('MCV')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('mcv.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($mcvs) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Controller') }}</th>
                    <th>{{ __('Model') }}</th>
                    <th>{{ __('View') }}</th>
                    <th>{{ __('Table') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($mcvs) > 0)
                    @foreach ($mcvs as $mcv)
                    
                        <tr data-entry-id="{{ $mcv->id }}">
                            <td>{{ $mcv->id }}</td>
                            <td>{{ $mcv->controller }}</td>
                            <td>{{ $mcv->model }}</td>
                            <td>{{ $mcv->view }}</td>
                            <td>{{ $mcv->table }}</td>
                            <td>{{ $mcv->status }}</td>
                            <td>{!! $mcv->mcvUserName['name'] ?? ''!!}</td>
                            <td>{!! $mcv->mcvUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('mcv.show',[$mcv->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('mcv.edit',[$mcv->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('mcv.destroy',[$mcv->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('mcv.mass_destroy') }}';
    </script>

@endsection