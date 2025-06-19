@extends('layouts.app')

@section('content')

<?php use App\Models\Currency;?>

@if(Currency::isUser())

<title>{{ __('Currency | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Currency')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('currency.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="exampleCurrency" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($currencies) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('Symbol') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($currencies) > 0)
                    @foreach ($currencies as $currency)
                    
                        <tr data-entry-id="{{ $currency->id }}">
                            <td>{{ $currency->currencysymbol }}</td>
                            <td>{{ $currency->currencyname }}</td>
                            <td>{{ $currency->status }}</td>
                            <td>{!! $currency->currencyUserName['name'] ?? ''!!}</td>
                            <td>{!! $currency->currencyUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <!-- <a href="{{ route('currency.show',[$currency->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a> -->
                                    <a href="{{ route('currency.edit',[$currency->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('currency.destroy',[$currency->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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
        window.route_mass_crud_entries_destroy = '{{ route('currency.mass_destroy') }}';
    </script>

    <script type="text/javascript" >

    $('#exampleCurrency').DataTable({
        layout: {
          topStart: {
              buttons: ['copy', 'csv', 'excel', 'print']
          }
        },
        scrollX: true,
        responsive: true,
        columnDefs: [{ width: '4%', targets: 0 }, { width: '10%', targets: 1 }, { width: '10%', targets: 2 }, { width: '10%', targets: 3 }, { width: '10%', targets: 4 }, { width: '10%', targets: 5 }] //the width of an column (e.g. 0 is first one)

    });
    </script>

@endsection