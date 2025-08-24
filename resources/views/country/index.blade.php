@extends('layouts.app')

@section('content')

<?php use App\Models\Country;?>

@if(Country::isAdmin())

<title>{{ __('Country | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Country')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('country.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="exampleCountry" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($countries) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('Code Short') }}</th>
                    <th>{{ __('Code Long') }}</th>
                    <th>{{ __('Short Name') }}</th>
                    <th>{{ __('Long Name') }}</th>
                    <th>{{ __('Code CAEN') }}</th>
                    <th>{{ __('Phone Prefix') }}</th>
                    <th>{{ __('URL suffix') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($countries) > 0)
                    @foreach ($countries as $country)
                    
                        <tr data-entry-id="{{ $country->id }}">
                            <td>{{ $country->countrycodeshort }}</td>
                            <td>{{ $country->countrycodelong }}</td>
                            <td>{{ $country->shortname }}</td>
                            <td>{{ $country->longname }}</td>
                            <td>{{ $country->codecaen }}</td>
                            <td>{{ $country->phonecode }}</td>
                            <td>{{ $country->urlsuffix }}</td>
                            <td>{{ $country->status }}</td>
                            <td>{!! $country->countryUserName['name'] ?? ''!!}</td>
                            <td>{!! $country->countryUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('country.show',[$country->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('country.edit',[$country->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('country.destroy',[$country->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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
        window.route_mass_crud_entries_destroy = '{{ route('country.mass_destroy') }}';
    </script>

    <script type="text/javascript" >

    $('#exampleCountry').DataTable({
        layout: {
          topStart: {
              buttons: ['copy', 'csv', 'excel', 'print']
          }
        },
        scrollX: true,
        responsive: true,
        //columnDefs: [{ width: '4%', targets: 0 }, { width: '4%', targets: 1 }, { width: '4%', targets: 4 }, { width: '4%', targets: 5 }, { width: '4%', targets: 6 }] //the width of an column (e.g. 0 is first one)

    });
    </script>

@endsection