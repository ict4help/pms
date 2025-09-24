<table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($invoices) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
    <thead>
        <tr class="text-bg-secondary">
            <th>{{ __('ID') }}</th>
            <th>{{ __('Invoice Number') }}</th>
            <th>{{ __('eFactura Status') }}</th>
            <th>{{ __('Efactura ANAF ID') }}</th>
            <th>{{__('Options') }}</th>
        </tr>
    </thead>
    
    <tbody>
        @if (count($invoices) > 0)
            @foreach ($invoices as $invoice)
            
                <tr data-entry-id="{{ $invoice->id }}">
                    <td>{{ $invoice->id }}</td>
                    <td><a href="{{ route('invoice.show',[$invoice->id]) }}">{{ $invoice->invoice_number }}</a></td>
                    @if($invoice->efactura_status == 'UNSENT')
                    <td class="text-bg-warning">{{ $invoice->efactura_status }}</td>
                    @else
                    <td>{{ $invoice->efactura_status }}</td>
                    @endif
                    <td>{{ $invoice->efactura_anafid }}</td>
                    <td>
                        <div class="input-invoice">
                            <button class="btn btn-sm btn-success rounded ms-1 resendBtn">
                                <i class="bi bi-upload me-1"></i><b>{{ __('Resend to ANAF') }}</b>
                            </button>
                            <a href="{{ route('invoice.edit',[$invoice->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></a>
                            <form method="POST" action="{{ route('invoice.destroy',[$invoice->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                            @csrf
                            @method ('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></button>
                            </form>
                        </div>
                    </td>
                </tr>                                            
            @endforeach
        @else
        @endif
    </tbody>
</table>