<table id="exampleCustomerDashboard" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($customersall) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
    <thead>
        <tr class="text-bg-secondary">
            <th>{{ __('Customer') }}</th>
            <th>{{ __('VAT') }}</th>
            <th>{{ __('Phone Number') }}</th>
            <th>{{ __('Country') }}</th>
            <th>{{ __('City') }}</th>
            <th>{{ __('ZIP') }}</th>
            <th>{{ __('County/Area') }}</th>
            <!-- <th>{{ __('Address') }}</th>
            <th>{{ __('Website') }}</th>
            <th>{{ __('Status') }}</th>
            <th>{{ __('Billing Country') }}</th>
            <th>{{ __('Billing County/Area') }}</th>
            <th>{{ __('Billing Address') }}</th>
            <th>{{ __('Billing City') }}</th>
            <th>{{ __('Billing ZIP') }}</th>
            <th>{{ __('Longitude') }}</th>
            <th>{{ __('Latitude') }}</th>
            <th>{{ __('Curency') }}</th>
            <th>{{ __('Curency Position') }}</th>
            <th>{{ __('License Key') }}</th>
            <th>{{ __('Created By') }}</th>
            <th>{{ __('Updated By') }}</th> -->
            <th>{{__('Options') }}</th>
        </tr>
    </thead>
    
    <tbody>
        @if (count($customersall) > 0)
            @foreach ($customersall as $customer)
            
                <tr data-entry-id="{{ $customer->id }}">
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->vatnr }}</td>
                    <td>{{ $customer->phonenumber }}</td>
                    <td>{{ $customer->country_id }}</td>
                    <td>{{ $customer->city }}</td>
                    <td>{{ $customer->zip }}</td>
                    <td>{{ $customer->county }}</td>
                    <!-- <td>{{ $customer->address }}</td>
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
                    <td>{{ $customer->currency_position }}</td>
                    <td>{{ $customer->license_key }}</td>
                    <td>{!! $customer->customerUserName['name'] ?? ''!!}</td>
                    <td>{!! $customer->customerUserName['name'] ?? ''!!}</td> -->
                    <td>
                        <div class="input-group">
                            <a href="{{ route('customer.show',[$customer->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                            <a href="{{ route('customer.edit',[$customer->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                            <form method="POST" action="{{ route('customer.destroy',[$customer->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                            @csrf
                            @method ('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}"></div></img></button>
                            </form>
                        </div>
                    </td>
                </tr>                                            
            @endforeach
        @else
        @endif
    </tbody>
</table>