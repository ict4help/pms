@extends('layouts.app')

@section('title', __('Payment | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Payment::class))

<x-blade-header title="Payment" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('payment.store') }}">
        @csrf
        
    <div class="text-start mb-2">
        <div class="row">

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="invoiceID">{{ __('Invoice') }}</label>
                <select class="form-select" name="invoice_id" id="invoiceID" aria-label="invoiceID" required>
                    <option value="" disabled selected>{{ __('Select...') }}</option>
                    @foreach($invoices as $invoice) <option value="{{ $invoice->id }}">{{ $invoice->invoice_number }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="paymentDue">{{ __('Payment Due') }}</label>
                <input type="text" id="paymentDue" class="form-control text-danger" aria-label="paymentDue" readonly>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="paymentMode">{{ __('Payment Mode') }}</label>
                <select class="form-select" name="paymode" id="paymentMode" aria-label="paymentMode" required>
                    <option value="" disabled selected>{{ __('Select...') }}</option>
                    <option value="Bank">{{ __('Bank') }}</option>
                    <option value="PO">{{ __('PO') }}</option>
                    <option value="Cash">{{ __('Cash') }}</option>
                    <option value="Other">{{ __('Other') }}</option>
                </select>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="transactionID">{{ __('Transaction ID') }}</label>
                <input type="text" name="transactionid" id="transactionID" class="form-control" aria-label="transactionID" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="paymentDate">{{ __('Payment Date') }}</label>
                <input type="date" name="paydate" id="paymentDate" class="form-control" aria-label="paymentDate" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-2" for="paymentAmount">{{ __('Payment Amount') }}</label>
                <input type="number" step="any" min="0" name="payamount" id="paymentAmount" class="form-control" aria-label="paymentAmount" required>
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
    {{ __('Forbiden access') }}
    </div>
@endif
@stop

@section('javascripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const invoiceSelect = document.getElementById('invoiceID');
    const paymentDueInput = document.getElementById('paymentDue');
    const paymentAmountInput = document.getElementById('paymentAmount');

    // Create a URL template using route(...)
    const baseUrl = "{{ route('payment.invoiceDue', ['id' => 'INVOICE_ID']) }}";

    invoiceSelect.addEventListener('change', function() {
        const invoiceId = this.value;
        if (!invoiceId) return;

        // Replace placeholder with actual ID
        const url = baseUrl.replace('INVOICE_ID', invoiceId);

        fetch(url)
            .then(response => response.json())
            .then(data => {
                paymentDueInput.value = data.due.toFixed(2);
                paymentAmountInput.value = "";
                // paymentAmountInput.max = data.due; ➡️ This makes typing 1.11 impossible, because 1.11 > 1.1099999999999999
                paymentAmountInput.max = Number(data.due).toFixed(2); // CLEAN max, not float-expanded, we change to number
            });
    });

    paymentAmountInput.addEventListener('input', function() {
        const maxDue = parseFloat(paymentDueInput.value || 0);
        const val = parseFloat(this.value);
        if (val > maxDue) {
            // this.value = maxDue;
            // DO NOT auto-correct instantly — just cap softly
            this.value = maxDue.toFixed(9);
        }
    });
});
</script>
@endsection