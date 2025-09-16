@extends('layouts.app')

@section('title', __('Payment | Edit'))

@section('content')

@if(App\Models\Payment::isAdmin())

<div class="shadow p-2 text-start"> 

    <div class="text-left fs-4"><b>{{ __('Payment') }} | {{ __('Create') }}</b><a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Back')}}"></a></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('payment.update', $payment->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start mb-2">
        <div class="row">

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-2" for="invoiceID">{{ __('Invoice') }}</label>
                <select class="form-select" name="invoice_id" id="invoiceID" aria-label="invoiceID" required>
                    @foreach($invoices as $invoice)
                        <option value="{{ $invoice->id }}"
                            @if($invoice->id == $payment->paymentInvoice['id']) selected @endif>
                            {{ $invoice->invoice_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="paymentMode">{{ __('Payment Mode') }}</label>
                <select class="form-select" name="paymode" id="paymentMode" aria-label="paymentMode" required>
                    @php
                        $paymodes = ['Bank', 'PO', 'Cash', 'Other'];
                    @endphp
                    @foreach ($paymodes as $paymode)
                        <option value="{{ $paymode }}" {{ $payment->paymode === $paymode ? 'selected' : '' }}>
                            {{ $paymode }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="transactionID">{{ __('Transaction ID') }}</label>
                <input type="text" name="transactionid" value="{{ old('transactionid', $payment->transactionid ?? '') }}" id="transactionID" class="form-control" aria-label="transactionID" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="paymentDate">{{ __('Payment Date') }}</label>
                <input type="date" name="paydate" value="{{ old('paydate', $payment->paydate ?? '') }}" id="paymentDate" class="form-control" aria-label="paymentDate" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="paymentAmount">{{ __('Payment Amount') }}</label>
                <input type="number" min="0" name="payamount" value="{{ old('payamount', $payment->payamount ?? '') }}" id="paymentAmount" class="form-control" aria-label="paymentAmount" required>
            </div>
        </div>
    </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('payment.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop