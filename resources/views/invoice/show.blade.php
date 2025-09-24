@extends('layouts.app')

@section('title', __('Invoice | View'))

@section('content')

@if(auth()->user()->isUser(App\Models\Invoice::class))

<div class="shadow p-3 text-start"> 

    <div class="fs-4"><b>{{ __('Invoice') }} | {{ __('View') }}</b><button class="btn btn-sm btn-dark text-white float-end"><a href="{{ route('invoice.generatePDF',[$invoice->id]) }}" target="_blank"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('EXPORT PDF') }}</b></a></button></div><hr>

    <div class="row">
        <div class="col-lg-3 text-center mb-2">Invoice Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyId">{{ __('Company') }}</label>
                        <select class="form-select" name="company_id" id="companyId" aria-label="companyId" disabled>
                            <option value="{{ $invoice->company_id }}" selected>{!! $invoice->invoiceCompany['name'] ?? ''!!}</option>
                            @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="supplierId">{{ __('Supplier') }}</label>
                        <select class="form-select" name="supplier_id" id="supplierId" aria-label="supplierId" disabled>
                            <option value="{{ $invoice->supplier_id }}" selected>{!! $invoice->invoiceSupplier['name'] ?? ''!!}</option>
                            @foreach($suppliers as $supplier) <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="customerId">{{ __('Customer') }}</label>
                        <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" disabled>
                            <option value="{{ $invoice->customer_id }}" selected>{!! $invoice->invoiceCustomer['name'] ?? ''!!}</option>
                            @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="projectId">{{ __('Project') }}</label>
                        <select class="form-select" name="project_id" id="projectId" aria-label="projectId" disabled>
                            <option value="{{ $invoice->project_id }}" selected>{!! $invoice->invoiceProject['name'] ?? ''!!}</option>
                            @foreach($projects as $project) <option value="{{ $project->id }}">{{ $project->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="invoiceNumber">{{ __('Invoice Number') }}</label>
                        <input type="text" name="invoice_number" value="{{ $invoice->invoice_number }}" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" disabled>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="invoiceDate">{{ __('Invoice Date') }}</label>
                        <input type="date" name="invoicedate" value="{{ $invoice->invoicedate }}" id="invoiceDate" class="form-control" aria-label="invoiceDate" disabled>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="dueDate">{{ __('Due Date') }}</label>
                        <input type="date" name="duedate" value="{{ $invoice->duedate }}" id="dueDate" class="form-control" aria-label="dueDate" disabled>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="InvoiceTypeCode">{{ __('Invoice Type Code') }}</label>
                        <select class="form-select" name="typecode" id="InvoiceTypeCode" aria-label="InvoiceTypeCode" disabled>
                            @php
                                $typecode1 = [
                                    '380' => 'Sales invoice',
                                    '381' => 'Cancellation invoice or credit note',
                                    '384' => 'Corrected invoice',
                                    '389' => 'Self-invoice',
                                    '751' => 'Self-invoice',
                                ];
                            @endphp
                            @foreach ($typecode1 as $typecode => $description)
                                <option value="{{ $typecode }}" {{ $invoice->typecode === $typecode ? 'selected' : '' }}>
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
                                <option value="{{ $descriptioncode }}" {{ $invoice->descriptioncode === $descriptioncode ? 'selected' : '' }}>
                                    {{ $descriptioncode }} - {{ __($description) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="statusInvoice">{{ __('Status') }}</label>
                        <select class="form-select" name="status" id="statusInvoice" aria-label="statusInvoice" disabled>
                            <option value="{{ $invoice->status }}" selected>{{ $invoice->status }}</option>
                            <option value="Draft">{{ __('Draft') }}</option>
                            <option value="Overdue">{{ __('Overdue') }}</option>
                            <option value="Unpaid">{{ __('Unpaid') }}</option>
                            <option value="Paid">{{ __('Paid') }}</option>
                            <option value="Cancelled">{{ __('Cancelled') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="paidInvoice">{{ __('Paid Amount') }}</label>
                        <input type="number" step="0.01" name="paid" value="{{ $invoice->paid }}" id="paidInvoice" class="form-control" aria-label="paidInvoice" disabled>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="assignedTo">{{ __('Assigned To') }}</label>
                        <select class="form-select" name="assigned_to" id="assignedTo" aria-label="assignedTo" disabled>
                            <option value="{{ $invoice->assigned_to }}" selected>{!! $invoice->invoiceAssigned['name'] ?? ''!!}</option>
                            @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 mb-4">
                            <label class="input-group mb-1" for="eFacturaStatus">{{ __('eFactura Status') }}</label>
                            <select class="form-select" name="efactura_status" id="eFacturaStatus" aria-label="eFacturaStatus" disabled>
                                @php
                                    $efacturastatus1 = ['SENT', 'UNSENT'];
                                @endphp
                                @foreach ($efacturastatus1 as $efacturastatus)
                                    <option value="{{ $efacturastatus }}" {{ $invoice->efactura_status === $efacturastatus ? 'selected' : '' }}>
                                        {{ $efacturastatus }}
                                    </option>
                                @endforeach            
                            </select>
                        </div>

                        <div class="col-sm-6 mb-4">
                            <label class="input-group mb-1" for="eFacturaAnafID">{{ __('Invoice Number') }}</label>
                            <input type="text" name="efactura_anafid" value="{{ $invoice->efactura_anafid }}" id="eFacturaAnafID" class="form-control" aria-label="eFacturaAnafID" disabled>
                        </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="noteInvoice">{{ __('Note') }}</label>
                        <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" disabled rows="5">{{ $invoice->note }}</textarea>
                    </div>
                </div>
            </div>
                <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger">Cancel</a>
        </div>

        <div class="col-lg-9 text-center">Item Details<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="p-4 mb-2">                        
                        @include('invoice.invoiceitem')                        
                    </div>
                </div><hr>

                <div class="row p-4">
                    <div class="col-md-6">Payments<hr>
                        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#creditnote" type="button" role="tab">
                                    Credit Note
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#invoice" type="button" role="tab">
                                    Invoice
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="creditnote" role="tabpanel">
                                @include('invoice.payment_creditnote')
                            </div>
                            <div class="tab-pane fade" id="invoice" role="tabpanel">
                                @include('invoice.payment_invoice')
                            </div>
                        </div><hr>
                    </div>
                    <div class="col-md-6">Total Detail<hr>
                        @if($customersid->default_currency == 'Before')
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2">
                                Subtotal:
                            </div>
                            <div class="col-sm-6 p-4 mb-2 border-bottom">
                                {{ $customersid->customerCurrency['currencysymbol'] }} {{ $totalnet }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-10 p-4 mb-2 text-end">
                                VAT:
                            </div>
                            <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                                {{ $customersid->customerCurrency['currencysymbol'] }} {{ $totalvat }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-10 p-4 mb-2 text-end">
                                Total:
                            </div>
                            <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                                {{ $customersid->customerCurrency['currencysymbol'] }} {{ $totalbrut }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-10 p-4 mb-2 text-end">
                                Paid:
                            </div>
                            <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                                {{ $customersid->customerCurrency['currencysymbol'] }} {{ $invoice->paid }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-10 p-4 mb-2 text-end">
                                Amount Due:
                            </div>
                            <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                                {{ $customersid->customerCurrency['currencysymbol'] }} {{ $amount_due }}
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-6 p-4 mb-2 text-end">
                                Subtotal:
                            </div>
                            <div class="col-6 p-4 mb-2 text-start border-bottom">
                                {{ $totalnet }} {{ $customersid->customerCurrency['currencysymbol'] }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 p-4 mb-2 text-end">
                                VAT:
                            </div>
                            <div class="col-6 p-4 mb-2 text-start border-bottom">
                                {{ $totalvat }} {{ $customersid->customerCurrency['currencysymbol'] }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 p-4 mb-2 text-end">
                                <b>Total:</b>
                            </div>
                            <div class="col-6 p-4 mb-2 text-start border-bottom">
                                <b>{{ $totalbrut }} {{ $customersid->customerCurrency['currencysymbol'] }}</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 p-4 mb-2 text-end">
                                Paid:
                            </div>
                            <div class="col-6 p-4 mb-2 text-start border-bottom">
                                {{ $invoice->paid }} {{ $customersid->customerCurrency['currencysymbol'] }}
                            </div>
                        </div>                
                        <div class="row">
                            @if($amount_due < 0)
                                <div class="col-6 p-4 mb-2 text-end text-danger">
                                    <b>Amount Due:</b>
                                </div>
                                <div class="col-6 p-4 mb-2 text-start text-danger border-bottom">
                                    <b>{{ $amount_due }} {{ $customersid->customerCurrency['currencysymbol'] }}</b>
                                </div>
                            @elseif($amount_due > 0)
                                <div class="col-6 p-4 mb-2 text-end text-warning">
                                    <b>You own money:</b>
                                </div>
                                <div class="col-6 p-4 mb-2 text-start text-warning border-bottom">
                                    <b>{{ $amount_due }} {{ $customersid->customerCurrency['currencysymbol'] }}</b>
                                </div>
                            @elseif($amount_due == 0)
                                <div class="col-6 p-4 mb-2 text-end text-success">
                                    <b>Amount Due:</b>
                                </div>
                                <div class="col-6 p-4 mb-2 text-start text-success border-bottom">
                                    <b>{{ $amount_due }} {{ $customersid->customerCurrency['currencysymbol'] }}</b>
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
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

@section('javascripts')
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

    // When typing in the credit amount input
    /*$(document).on('input', '#amount_credit', function () {
        let amountCredit = parseFloat($(this).val()) || 0;  
        let amountDue = parseFloat($('#amount_due').val()) || 0;

        // ✅ Set max value for amount_credit input dynamically
        if (amountCredit > amountDue) {
            amountCredit = amountDue;
            $(this).val(amountCredit.toFixed(2)); // clamp the value
        }

        // remain = invoiceAmount - amountCredit (so it decreases as you apply credit)
        let remain = amountDue - amountCredit;  

        $('#remain_amount').val(remain.toFixed(2));
    });*/

</script>
@endsection