@extends('layouts.app')

@section('title', __('Credit Note | View'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\CreditNote::class))

<div class="container-fluid shadow p-4 text-start"> 

    <div class="text-left fs-4"><b>{{ __('Credit Note') }} | {{ __('View') }}</b><div class="form-group float-end"><a href="#" class="btn btn-sm btn-outline-success apply-invoice-btn" data-id="{{ $creditnote->id }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Apply to Invoice"><i class="bi bi-arrow-repeat fs-6"> Apply to Invoice</i></a><button class="btn btn-sm btn-dark text-white ms-4"><a href="{{ route('creditnote.generatePDF',[$creditnote->id]) }}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('EXPORT PDF') }}</b></a></button></div></div><hr>

    <div class="row mt-4">
        <div class="col-sm-12 col-md-12 col-lg-3 col-xlg-3 text-center mb-2">Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">

                    <div class="col-sm-12 mb-4">
                        <!-- <label class="input-group mb-1" for="creditnoteNumber">{{ __('Credit Note Number') }}</label> -->
                        <input type="text" name="creditnote_number" hidden value="{{ $creditnote->creditnote_number }}" id="creditnoteNumber" class="form-control" aria-label="creditnoteNumber" disabled>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="invoiceID">{{ __('Invoice') }}</label>
                        <!-- <select class="form-select" name="invoice_id" value="{{ $creditnote->creditnoteInvoice['invoice_number'] }}" id="invoiceID" aria-label="invoiceID" disabled></select> -->
                        <select class="form-select" name="invoice_id" id="invoiceID" aria-label="invoiceID" disabled>
                            @foreach($invoices as $invoice)
                                <option value="{{ $invoice->id }}"
                                    @if($invoice->id == $creditnote->creditnoteInvoice['id']) selected @endif>
                                    {{ $invoice->invoice_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteDate">{{ __('Credit Note Date') }}</label>
                        <input type="date" name="creditnotedate" value="{{ old('creditnotedate', $creditnote->creditnotedate ?? '') }}" id="creditnoteDate" class="form-control" aria-label="creditnoteDate" disabled>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteTypeCode">{{ __('Type Code') }}</label>
                        <select class="form-select" name="typecode" id="creditnoteTypeCode" aria-label="creditnoteTypeCode" disabled>
                            @php
                                $typecode1 = [
                                    '380' => 'Sales Invoice',
                                    '381' => 'Cancellation Invoice or Credit Note',
                                    '384' => 'Corrected Invoice',
                                    '389' => 'Self-Invoice',
                                    '751' => 'Self-Invoice',
                                ];
                            @endphp
                            @foreach ($typecode1 as $typecode => $description)
                                <option value="{{ $typecode }}" {{ $creditnote->typecode === $typecode ? 'selected' : '' }}>
                                    {{ $typecode }} - {{ __($description) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="DescriptionCode">{{ __('Description Code') }}</label>
                        <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode" disabled>
                            @php
                                $descriptioncode1 = [
                                    '3' => 'Invoice issue date',
                                    '35' => 'Actual delivery date',
                                    '432' => 'Payment date',
                                ];
                            @endphp
                            @foreach ($descriptioncode1 as $descriptioncode => $description)
                                <option value="{{ $descriptioncode }}" {{ $creditnote->descriptioncode === $descriptioncode ? 'selected' : '' }}>
                                    {{ $descriptioncode }} - {{ __($description) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteStatus">{{ __('Status') }}</label>
                        <input type="text" name="status" value="{{ old('status', $creditnote->status ?? '') }}" id="creditnoteStatus" class="form-control" aria-label="creditnoteStatus" disabled>
                    </div>                    

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="notecreditnote">{{ __('Note') }}</label>
                        <textarea type="textarea" name="note" id="notecreditnote" class="form-control" aria-label="notecreditnote" placeholder="This will be visible in the creditnote footer page." disabled rows="5">{{ old('note', $creditnote->note ?? '') }}</textarea>
                    </div>
                </div>
            </div>
            <a href="{{ route('creditnote.index') }}" class="btn btn-sm btn-danger">Cancel</a>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-9 col-xlg-9 text-center">Items<hr>
            @if($customersid->currency_position == 'Before')
            <div class="row">
                <div class="col-sm-6 p-4 mb-2 text-end">
                    <b>Amount: {{ $currency->currencysymbol }} {{ $amount_due }}</b>
                </div>
                <div class="col-sm-6 p-4 mb-2 text-start text-danger border-bottom"> 
                    <b style="text-bg-primary">{{ $currency->currencysymbol }} {{ $amount_due }}</b>
                </div>
            </div>
            @else           
            <div class="row">
                <div class="col-sm-6 p-4 mb-2 text-end text-success">
                    <b>Total:</b>
                </div>
                <div class="col-sm-6 p-4 mb-2 text-start text-success"> 
                    <b> {{ $amount_due }} {{ $currency->currencysymbol }}</b>
                </div>
            </div>
            @endif
            <hr>
            @include('creditnote.creditnoteitem')
        </div>
    </div>
    @include('creditnote.applytoinvoice')
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')

<script>
    $(document).on('click', '.apply-invoice-btn', function (e) {
        e.preventDefault();
        let creditnoteId = $(this).data('id');

        $.get("{{ url('/creditnote') }}/" + creditnoteId + "/showModal")
            .done(function (data) {
                // Fill modal fields
                $('#creditnote_id').val(data.creditnote_id);
                $('#invoice_id').val(data.invoice_id);
                $('#invoice_number').val(data.invoice_number);
                $('#invoicedate').val(data.invoicedate);
                $('#invoice_amount').val(data.invoice_amount);
                $('#paid').val(data.paid);
                $('#amount_due').val(data.amount_due.toFixed(2));
                $('#amount_credit').val(data.amount_credit);
                $('#remain_amount').val(data.remain_amount.toFixed(2));

                // ✅ Set max value for amount_credit input dynamically
                $('#amount_credit').attr('max', data.amount_due);

                // Show modal
                $('#applyInvoiceModal').modal('show');
            })
            .fail(function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    alert(xhr.responseJSON.error); // Simple alert
                    // Or show error nicely in your page with toastr/swal/etc.
                } else {
                    alert("An unexpected error occurred.");
                }
            });
    });

</script>

@stop