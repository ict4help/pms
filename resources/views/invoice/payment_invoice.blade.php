<div class="table-responsive">
	<table id="examplepayment" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($payments) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
        <thead>
            <tr class="text-bg-secondary">
                <th>{{ __('ID') }}</th>
                <th>{{ __('Invoice No.') }}</th>
                <th>{{ __('Mode') }}</th>
                <th>{{ __('Transaction ID') }}</th>
                <th>{{ __('Date') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Option') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($payments) > 0)
                @foreach ($payments as $payment)
                
                    <tr data-entry-id="{{ $payment->id }}">
                        <td>{{ $payment->id }}</td>
                        <td><a href="{{ route('invoice.show',[$payment->invoice_id]) }}" target="_blank">{!! $payment->paymentInvoice['invoice_number'] ?? ''!!}</a></td>
                        <td>{{ $payment->paymode }}</td>
                        <td>{{ $payment->transactionid }}</td>
                        <td>{{ $payment->paydate }}</td>
                        <td>{{ $payment->payamount }}</td>
                        <td>
                            <div class="input-group">
                                <form method="POST" action="{{ route('payment.destroy',[$payment->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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