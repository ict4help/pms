@extends('layouts.app')

@section('content')

<?php use App\Models\Customer;?>

@if(Customer::isUser())

<title>{{ __('Customer | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Customer')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('customer.create')}}"><span class="badge"><i class="bi bi-arrow-right-square"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="exampleCustomer" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($customers) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Customer') }}</th>
                    <th>{{ __('VAT No.') }}</th>
                    <th>{{ __('CUI') }}</th>
                    <th>{{ __('CIF') }}</th>
                    <th>{{ __('Phone Number') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Country') }}</th>
                    <th>{{ __('City') }}</th>
                    <!-- <th>{{ __('ZIP') }}</th>
                    <th>{{ __('County/Area') }}</th>
                    <th>{{ __('Address') }}</th>
                    <th>{{ __('Bank Name') }}</th>
                    <th>{{ __('Bank Account') }}</th>
                    <th>{{ __('Website') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Billing Country') }}</th>
                    <th>{{ __('Billing County/Area') }}</th>
                    <th>{{ __('Billing Address') }}</th>
                    <th>{{ __('Billing City') }}</th>
                    <th>{{ __('Billing ZIP') }}</th>
                    <th>{{ __('Longitude') }}</th>
                    <th>{{ __('Latitude') }}</th>
                    <th>{{ __('Currency') }}</th>
                    <th>{{ __('Currency Position') }}</th> -->
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($customers) > 0)
                    @foreach ($customers as $customer)
                    
                        <tr data-entry-id="{{ $customer->id }}">
                            <td>{{ $customer->id }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->vatnr }}</td>
                            <td>{{ $customer->cuinr }}</td>
                            <td>{{ $customer->cifnr }}</td>
                            <td>{{ $customer->phonenumber }}</td>
                            <td>{{ $customer->email }}</td>
                            <!-- <td>{{ $customer->country_id }}</td> -->
                            <td>{!! $customer->countryName['countrycodeshort'] ?? ''!!}</td>
                            <td>{{ $customer->city }}</td>
                            <!-- <td>{{ $customer->zip }}</td>
                            <td>{{ $customer->county }}</td>
                            <td>{{ $customer->address }}</td>
                            <td>{{ $customer->bank_name }}</td>
                            <td>{{ $customer->bank_account }}</td>
                            <td>{{ $customer->website }}</td>
                            <td>{{ $customer->status }}</td>
                            <td>{{ $customer->billing_country }}</td>
                            <td>{{ $customer->billing_county }}</td>                            
                            <td>{{ $customer->billing_address }}</td>
                            <td>{{ $customer->billing_city }}</td>
                            <td>{{ $customer->billing_zip }}</td>
                            <td>{{ $customer->longitude }}</td>
                            <td>{{ $customer->latitude }}</td>
                            <td>{{ $customer->default_currency }}</td>
                            <td>{{ $customer->currency_position }}</td> -->
                            <td>{!! $customer->customerUserName['name'] ?? ''!!}</td>
                            <td>{!! $customer->customerUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('customer.show',[$customer->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('customer.edit',[$customer->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('customer.destroy',[$customer->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                    <a href="{{ route('customer.cloneCustomer',[$customer->id]) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Clone" onclick="return confirm('{{__('Clone Confirm')}}');"><i class="bi bi-copy"></i></a>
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

<script type="text/javascript" >

    $('#exampleCustomer').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '15%', targets: 0 }, { width: '15%', targets: 1 }, { width: '8%', targets: 2 }, { width: '8%', targets: 3 }, { width: '10%', targets: 4 }, { width: '8%', targets: 5 }, { width: '10%', targets: 6 }, { width: '8%', targets: 7 }] //the width of an column (e.g. 0 is first one)

});
</script>

@endsection