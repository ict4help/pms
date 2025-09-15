@extends('layouts.app')

@section('content')

<?php use App\Models\Invoice;?>

@if(Invoice::isUser())

<title>{{ __('Invoice') }}</title>

<div class="container-fluid shadow p-4 text-start"> 

    <div class="text-left fs-4"><b>{{ __('Invoice') }} | {{ __('View') }}</b><button class="btn btn-sm btn-dark text-white float-end"><a href="{{ route('invoice.generatePDF',[$invoice->id]) }}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('EXPORT PDF') }}</b></a></button></div><hr>

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-3 col-xlg-3 text-center mb-2">Invoice Details<hr>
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

                    <div class="col-sm-12 mb-5">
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

                    <div class="col-sm-12 mb-5">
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

                    <div class="col-sm-6 mb-2">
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

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="noteInvoice">{{ __('Note') }}</label>
                        <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" disabled rows="5">{{ $invoice->note }}</textarea>
                    </div>
                </div>
            </div>
                <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger">Cancel</a>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-9 col-xlg-9 text-center">Item Details<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 p-4 mb-2">
                        
                        @include('invoice.invoiceitem')
                        
                    </div>
                </div><hr>

                @if($customersid->default_currency == 'Before')
                <div class="row">
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        Subtotal:
                    </div>
                    <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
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
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        Subtotal:
                    </div>
                    <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                        {{ $totalnet }} {{ $customersid->customerCurrency['currencysymbol'] }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        VAT:
                    </div>
                    <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                        {{ $totalvat }} {{ $customersid->customerCurrency['currencysymbol'] }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        <b>Total:</b>
                    </div>
                    <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                        <b>{{ $totalbrut }} {{ $customersid->customerCurrency['currencysymbol'] }}</b>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        Paid:
                    </div>
                    <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                        {{ $invoice->paid }} {{ $customersid->customerCurrency['currencysymbol'] }}
                    </div>
                </div>                
                <div class="row">
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        <b>Amount Due:</b>
                    </div>
                    @if($amount_due > 0)
                    <div class="col-sm-2 p-4 mb-2 text-end text-warning border-bottom">                        
                        <b>You own money = {{ $amount_due }} {{ $customersid->customerCurrency['currencysymbol'] }}</b>
                    @elseif($amount_due == 0)
                    <div class="col-sm-2 p-4 mb-2 text-end text-success border-bottom"> 
                        <b style="text-bg-primary">{{ $amount_due }} {{ $customersid->customerCurrency['currencysymbol'] }}</b>
                    </div>
                    @else
                    <div class="col-sm-2 p-4 mb-2 text-end text-danger border-bottom"> 
                        <b style="text-bg-primary"> {{ $amount_due }} {{ $customersid->customerCurrency['currencysymbol'] }}</b>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')

<script type="text/javascript">

    $('#invoiceInvoiceItem').DataTable({
        layout: {
          topStart: {
              buttons: ['copy', 'csv', 'excel', 'print']
          }
        },
        scrollX: true,
        responsive: true,
        columnDefs: [{ width: '6%', targets: 0 }, { width: '20%', targets: 1 }, { width: '20%', targets: 2 }, { width: '6%', targets: 3 }, { width: '6%', targets: 4 }, { width: '6%', targets: 5 }, { width: '6%', targets: 6 }, { width: '6%', targets: 7 }] //the width of an column (e.g. 0 is first one)

    });

</script>

@stop