@extends('layouts.app')

@section('title', __('Payment'))

@section('content')

@if(App\Models\Payment::isAdmin())

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Payment')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('payment.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($payments) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Payment No.') }}</th>
                    <th>{{ __('Invoice No.') }}</th>
                    <th>{{ __('Mode') }}</th>
                    <th>{{ __('Transaction ID') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($payments) > 0)
                    @foreach ($payments as $payment)
                    
                        <tr data-entry-id="{{ $payment->id }}">
                            <td>{{ $payment->id }}</td>
                            <td>{{ $payment->payment_number }}</td>
                            <td><a href="{{ route('invoice.show',[$payment->invoice_id]) }}" target="_blank">{!! $payment->paymentInvoice['invoice_number'] ?? ''!!}</a></td>
                            <td>{{ $payment->paymode }}</td>
                            <td>{{ $payment->transactionid }}</td>
                            <td>{{ $payment->paydate }}</td>
                            <td>{{ $payment->payamount }}</td>
                            <td>{!! $payment->paymentUserName['name'] ?? ''!!}</td>
                            <td>{!! $payment->paymentUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('payment.show',[$payment->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <!-- <a href="{{ route('payment.edit',[$payment->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a> -->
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
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop