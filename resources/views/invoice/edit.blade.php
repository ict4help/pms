@extends('layouts.app')

@section('title', __('Invoice | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Invoice::class))

<div class="shadow p-3 text-start"> 

    <div class="fs-4"><b>{{ __('Invoice') }} | {{ __('Edit') }}</b><button class="btn btn-sm btn-dark text-white float-end"><a href="{{ route('invoice.generatePDF',[$invoice->id]) }}" target="_blank"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('EXPORT PDF') }}</b></a></button></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('invoice.update', $invoice->id) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-3 col-xlg-3 text-center mb-2">Details<hr>
                <div class="border p-2 align-items-start">
                    <div class="row">
                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="companyId">{{ __('Company') }}</label>
                            <select class="form-select" name="company_id" id="companyId" aria-label="companyId" required>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}"
                                        @if($company->id == $invoice->invoiceCompany['id']) selected @endif>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="supplierId">{{ __('Supplier') }}</label>
                            <select class="form-select" name="supplier_id" id="supplierId" aria-label="supplierId" required>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        @if($supplier->id == $invoice->invoiceSupplier['id']) selected @endif>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="customerID">{{ __('Customer') }}</label>
                            <select class="form-select" name="customer_id" id="customerID" aria-label="customerID" required>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        @if($customer->id == $invoice->invoiceCustomer['id']) selected @endif>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-12 mb-4" id="projectContentDiv">
                            <label class="input-group mb-1" for="projectId">{{ __('Project') }}</label>
                            <select class="form-select" name="project_id" id="projectId" aria-label="projectId" required="true">
                                <option value="{{ $invoice->project_id }}">{{ $projectName }}</option>
                            </select>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="invoiceNumber">{{ __('Invoice Number') }}</label>
                            <input type="text" name="invoice_number" value="{{ $invoice->invoice_number }}" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" readonly>
                        </div>

                        <div class="col-sm-6 mb-4">
                            <label class="input-group mb-1" for="invoiceDate">{{ __('Invoice Date') }}</label>
                            <input type="date" name="invoicedate" value="{{ $invoice->invoicedate }}" id="invoiceDate" class="form-control" aria-label="invoiceDate" required>
                        </div>

                        <div class="col-sm-6 mb-4">
                            <label class="input-group mb-1" for="dueDate">{{ __('Due Date') }}</label>
                            <input type="date" name="duedate" value="{{ $invoice->duedate }}" id="dueDate" class="form-control" aria-label="dueDate" required>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="InvoiceTypeCode">{{ __('Invoice Type Code') }}</label>
                            <select class="form-select" name="typecode" id="InvoiceTypeCode" aria-label="InvoiceTypeCode" required>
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
                            <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode" required>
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
                            <!-- <input type="text" name="status" value="Unpaid" id="statusInvoice" class="form-control" aria-label="statusInvoice" readonly> -->
                            <select class="form-select" name="status" id="statusInvoice" aria-label="statusInvoice" required>
                                @php
                                    $status1 = ['Draft', 'Overdue', 'Unpaid', 'Cancelled'];
                                @endphp
                                @foreach ($status1 as $status)
                                    <option value="{{ $status }}" {{ $invoice->status === $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach            
                            </select>
                        </div>

                        <div class="col-sm-6 mb-4">
                            <label class="input-group mb-1" for="paidInvoice">{{ __('Paid Amount') }}</label>
                            <input type="number" step="0.01" name="paid" value="{{ $invoice->paid }}" id="paidInvoice" class="form-control" aria-label="paidInvoice" readonly>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="assignedTo">{{ __('Assigned To') }}</label>
                            <select class="form-select" name="assigned_to" id="assignedTo" aria-label="assignedTo" required>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        @if($user->id == $invoice->invoiceAssigned['id']) selected @endif>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6 mb-4">
                            <label class="input-group mb-1" for="eFacturaStatus">{{ __('eFactura Status') }}</label>
                            <select class="form-select" name="efactura_status" id="eFacturaStatus" aria-label="eFacturaStatus" required>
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
                            <label class="input-group mb-1" for="eFacturaAnafID">{{ __('ANAF ID') }}</label>
                            <input type="text" name="efactura_anafid" value="{{ $invoice->efactura_anafid }}" id="eFacturaAnafID" class="form-control" aria-label="eFacturaAnafID" readonly>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="noteInvoice">{{ __('Note') }}</label>
                            <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" placeholder="This will be visible in the Invoice footer page." required rows="5">{{ $invoice->note }}</textarea>
                        </div>
                    </div>
                </div>
                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
                <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
                <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger">Cancel</a>
            </div>

            <div class="col-sm-12 col-md-12 col-lg-9 col-xlg-9 text-center">Add Items<hr>
                <div class="border p-2 align-items-start mb-2">
                    <div class="row">
                        <div class="col-sm-12 p-4 mb-2">
                            <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button>
                            <table id="exampleInvoiceItemAddRow" class="display" style="width:100%">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Item</th>
                                        <th>Code</th>
                                        <th>Tax %</th>                                    
                                        <th>Price</th>
                                        <th>Unit</th>
                                        <th>QTY</th>
                                        <th>Discount</th>
                                        <th>Subtotal</th>
                                        <th>VAT</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>               
                        </div>
                    </div>

                    <div class="row p-4">
                        <div class="col-sm-6">Before Update<hr>
                            @if($customersid->currency_position == 'Before')
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    Subtotal:
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                    {{ $customersid->currencysymbol }} {{ $totalnet }}
                                    <input type="text" id="totalnetDB" value="{{ $totalnet }}" class="text-end totalnetDB" hidden>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    VAT:
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                    {{ $customersid->currencysymbol }} {{ $totalvat }}
                                    <input type="text" id="totalvatDB" value="{{ $totalvat }}" class="text-end totalvatDB" hidden>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    Total:
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                    {{ $customersid->currencysymbol }} {{ $totalbrut }}
                                    <input type="text" id="totalbrutDB" value="{{ $totalbrut }}" class="text-end totalbrutDB" hidden>
                                </div>
                            </div>
                            @else
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    Subtotal:
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                    {{ $totalnet }} {{ $customersid->currencysymbol }}
                                    <input type="text" id="totalnetDB" value="{{ $totalnet }}" class="text-end totalnetDB" hidden>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    VAT:
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                    {{ $totalvat }} {{ $customersid->currencysymbol }}
                                    <input type="text" id="totalvatDB" value="{{ $totalvat }}" class="text-end totalvatDB" hidden>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    Total:
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                    {{ $totalbrut }} {{ $customersid->currencysymbol }}
                                    <input type="text" id="totalbrutDB" value="{{ $totalbrut }}" class="text-end totalbrutDB" hidden>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="col-sm-6">After Update<hr>
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    <label>Subtotal:</label>
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start">
                                    <input type="text" id="totalnetupdated" class="text-end totalnetupdated" readonly>
                                    + {{ $totalnet }} <input type="text" id="totalNetInvoice" class="text-end totalNetInvoice" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    <label>VAT:</label>
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start">
                                    <input type="text" id="totalvatupdated" class="text-end totalvatupdated" readonly>
                                    + {{ $totalvat }} <input type="text" id="totalVATInvoice" class="text-end totalVATInvoice" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    <label>Total:</label>
                                </div>
                                <div class="col-sm-6 p-4 mb-2 text-start">
                                    <input type="text" id="totalbrutupdated" class="text-end totalbrutupdated" readonly>
                                    + {{ $totalbrut }} <input type="text" id="totalBrutInvoice" class="text-end text-white bg-success totalBrutInvoice" readonly>
                                </div>
                            </div>

                            @if($customersid->currency_position == 'Before')
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    <b>Amount Due:</b>
                                </div>
                                @if($amount_due > 0)
                                <div class="col-sm-6 p-4 mb-2 text-start text-warning border-bottom">                        
                                    <b>You own money ={{ $customersid->currencysymbol }} {{ $amount_due }}</b>
                                </div>
                                @elseif($amount_due == 0)
                                <div class="col-sm-6 p-4 mb-2 text-start text-success border-bottom"> 
                                    <b style="text-bg-primary">{{ $customersid->currencysymbol }} {{ $amount_due }}</b>
                                </div>
                                @else
                                <div class="col-sm-6 p-4 mb-2 text-start text-danger border-bottom"> 
                                    <b style="text-bg-primary">{{ $customersid->currencysymbol }} {{ $amount_due }}</b>
                                </div>
                                @endif
                            </div>
                            @else           
                            <div class="row">
                                <div class="col-sm-6 p-4 mb-2 text-end">
                                    <b>Amount Due:</b>
                                </div>
                                @if($amount_due > 0)
                                <div class="col-sm-6 p-4 mb-2 text-start text-warning border-bottom">                        
                                    <b>You own money = {{ $amount_due }} {{ $customersid->currencysymbol }}</b>
                                </div>
                                @elseif($amount_due == 0)
                                <div class="col-sm-6 p-4 mb-2 text-start text-success border-bottom"> 
                                    <b style="text-bg-primary">{{ $amount_due }} {{ $customersid->currencysymbol }}</b>
                                </div>
                                @else
                                <div class="col-sm-6 p-4 mb-2 text-start text-danger border-bottom"> 
                                    <b style="text-bg-primary"> {{ $amount_due }} {{ $customersid->currencysymbol }}</b>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="col-sm-12 col-md-12 col-lg-12 col-xlg-12 text-center">Item Details<hr>
        <div class="border p-2 align-items-start mb-2">
            <div class="row">
                <div class="col-sm-12 p-4 mb-2">
                    @include('invoice.invoiceitem')
                </div>
            </div>
        </div>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
<style>
    /* MOBILE: turn table into stacked input cards */
@media (max-width: 1080px) {
    #exampleInvoiceItemAddRow {
        display: block;
    }

    #exampleInvoiceItemAddRow thead {
        display: none;
    }

    #exampleInvoiceItemAddRow tbody, 
    #exampleInvoiceItemAddRow tr {
        display: block;
        width: 100%;
    }

    #exampleInvoiceItemAddRow tr {
        background: #fff;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 10px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    #exampleInvoiceItemAddRow td, 
    #exampleInvoiceItemAddRow th {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border: none;
    }

    /* Label for each field */
    #exampleInvoiceItemAddRow td::before, 
    #exampleInvoiceItemAddRow th::before {
        content: attr(data-label);
        font-weight: bold;
        margin-right: 10px;
        min-width: 40%;
        text-align: left;
    }

    /* Inputs full width */
    #exampleInvoiceItemAddRow input,
    #exampleInvoiceItemAddRow select {
        width: 100% !important;
        max-width: 100%;
        margin-left: 10px;
    }
}

</style>
@stop

@section('javascript')

<script type="text/javascript" >

    $('#exampleInvoiceItemAddRow').DataTable({
    layout: {
      topStart: {
          //buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    columnDefs: [{ width: '4%', targets: 0 }, { width: '10%', targets: 1 }, { width: '10%', targets: 2 }, { width: '8%', targets: 3 }, { width: '10%', targets: 4 }, { width: '10%', targets: 5 }, { width: '8%', targets: 6 }, { width: '8%', targets: 7 }, { width: '8%', targets: 8 }, { width: '6%', targets: 9 }, { width: '8%', targets: 10 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript"> 
$(document).ready(function(){  
    var i = 1;
    var totalnetDB = {{ $totalnet }}; // Fetch service fee from backend
    var totalvatDB = {{ $totalvat }};
    var totalbrutDB = {{ $totalbrut }};

    // Add new rows dynamically
    $('#add').click(function(){  
    i++;

        $('#exampleInvoiceItemAddRow tbody').append(`
            <tr id="row${i}">

                <td data-label="">
                    <button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove">
                        <i class="bi bi-x-square"></i>
                    </button>
                </td>

                <td data-label="Item">
                    <select class="form-select item-select" name="item_id[]" required>
                        <option value="" disabled selected>{{ __("Select...") }}</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                        @endforeach
                    </select>
                </td>

                <td data-label="Code">
                    <input type="text" name="item_code[]" class="form-control item_code" readonly>
                </td>

                <td data-label="Tax %">
                    <input type="text" name="tax_id[]" class="form-control tax_id" readonly>
                </td>

                <td data-label="Price">
                    <input type="text" name="price[]" class="form-control price" readonly>
                </td>

                <td data-label="Unit">
                    <input type="hidden" name="unit_id[]" class="form-control unit_id">
                    <input type="text" name="unitname[]" class="form-control unitname" readonly>
                </td>

                <td data-label="Qty">
                    <input type="number" step="any" min="0" name="qty[]" class="form-control qty" required>
                </td>

                <td data-label="Discount">
                    <input type="number" step="any" min="0" value="0" name="discount[]" class="form-control discount" required>
                </td>

                <td data-label="Subtotal">
                    <input type="text" name="subtotal[]" class="form-control subtotal" readonly>
                </td>

                <td data-label="VAT">
                    <input type="text" name="subtotalvat[]" class="form-control subtotalvat" readonly>
                </td>

                <td data-label="Total">
                    <input type="text" name="subtotalbrut[]" class="form-control subtotalbrut" readonly>
                </td>

            </tr>
        `);  
    });

    // Remove a row
    $(document).on('click', '.btn_remove', function(){  
        const buttonId = $(this).attr("id");  
        $('#row' + buttonId).remove();  
        // Update the total when a row is removed
        calculateTotalNetUpdated();
        calculateTotalVATUpdated();
        calculateTotalBrutUpdated();
    });

    // Populate item details dynamically
    $(document).on('change', '[name="item_id[]"]', function(e){
        var item_id1 = $(this).val(); // Selected ID
        var row = $(this).closest('tr'); // Find the current row

        /*// Perform the AJAX call
        $.get('{{url('itemid-dropdown')}}?item_id=' + item_id1, function(data){
            row.find('[name="item_code[]"]').val(''); // Resetare celule
            row.find('[name="tax_id[]"]').val('');
            row.find('[name="price[]"]').val('');
            row.find('[name="unit_id[]"]').val('');
            row.find('.unit_id_hidden').val('');
            row.find('.unit_id_display').val('');

            // Update values with received data
            $.each(data, function(create, pathObj){
                row.find('[name="item_code[]"]').val(pathObj.item_code);
                row.find('[name="tax_id[]"]').val(pathObj.tax_id);
                row.find('[name="price[]"]').val(pathObj.price);
                row.find('[name="unit_id[]"]').val(pathObj.unit_id);
            });

            // Recalculate subtotals and totals after population
                calculateSubtotals();
                calculateTotalNetUpdated();
                calculateTotalVATUpdated();
                calculateTotalBrutUpdated();
        });*/

        // Perform AJAX call
        $.get('{{ url('itemid-dropdown') }}?item_id=' + item_id1, function(data) {
            if (data.error) {
                alert(data.error); // Show error if item is not found
                return;
            }

            // Reset fields before updating
            row.find('[name="item_code[]"]').val('');
            row.find('[name="tax_id[]"]').val('');
            row.find('[name="price[]"]').val('');
            row.find('[name="unit_id[]"]').val('');
            row.find('[name="unitname[]"]').val('');

            // Update fields with received data
            row.find('[name="item_code[]"]').val(data.item_code);
            row.find('[name="tax_id[]"]').val(data.tax_id);
            row.find('[name="price[]"]').val(data.price).trigger('change');
            row.find('[name="unit_id[]"]').val(data.unit_id);
            row.find('[name="unitname[]"]').val(data.unitname); // Correctly set unit name

            // Manually trigger calculations after updating fields
            row.find('.price, .qty, .discount').trigger('input');
        }).fail(function(xhr) {
            alert("Error: " + xhr.responseText); // Display error message
        });
    });

    // Update subtotal, totalnet and totalbrut dynamically
    $(document).on('input change', '.price, .qty, .discount', function(){
        calculateSubtotals();
        calculateTotalNetUpdated();
        calculateTotalVATUpdated();
        calculateTotalBrutUpdated();
    });

    // Function to calculate subtotal for each row
    function calculateSubtotals() {
        $('#exampleInvoiceItemAddRow tr').each(function() {
            const row = $(this);
            const tax_id = parseFloat(row.find('.tax_id').val()) || 0;
            const price = parseFloat(row.find('.price').val()) || 0;
            const qty = parseFloat(row.find('.qty').val()) || 0;
            const discount = parseFloat(row.find('.discount').val()) || 0;
            const subtotal = (price * qty) - discount;
            const subtotalvat = (subtotal * tax_id) / 100;
            //const subtotalvat = (((price * qty) - discount) * (tax_id/100));
            const subtotalbrut = subtotal + subtotalvat;
            row.find('.subtotal').val(subtotal.toFixed(2));
            row.find('.subtotalvat').val(subtotalvat.toFixed(2));
            row.find('.subtotalbrut').val(subtotalbrut.toFixed(2));
        });
    }

    // Function to calculate the totalnetupdated for all rows
    function calculateTotalNetUpdated() {
        let totalnetupdated = 0;
        let totalNetInvoice = 0;
        $('.subtotal').each(function() {
            const value = parseFloat($(this).val()) || 0;            
            totalnetupdated += value;            
        });

        totalNetInvoice = totalnetupdated + totalnetDB;

        $('#totalnetupdated').val(totalnetupdated.toFixed(2)); // Update the totalnetupdated field
        $('#totalNetInvoice').val(totalNetInvoice.toFixed(2)); // Update the totalNetInvoice field
    }

    // Function to calculate the totalvatupdated for all rows
    function calculateTotalVATUpdated() {
        let totalvatupdated = 0;
        let totalVATInvoice = 0;
        $('.subtotalvat').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalvatupdated += value;
        });

        totalVATInvoice = totalvatupdated + totalvatDB;

        $('#totalvatupdated').val(totalvatupdated.toFixed(2)); // Update the totalvatupdated field
        $('#totalVATInvoice').val(totalVATInvoice.toFixed(2)); // Update the totalVATInvoice field
    }

    // Function to calculate the totalbrutupdated for all rows
    function calculateTotalBrutUpdated() {
        let totalbrutupdated = 0;
        let totalBrutInvoice = 0;
        $('.subtotalbrut').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalbrutupdated += value;
        });

        totalBrutInvoice = totalbrutupdated + totalbrutDB;

        $('#totalbrutupdated').val(totalbrutupdated.toFixed(2)); // Update the totalbrutupdated field
        $('#totalBrutInvoice').val(totalBrutInvoice.toFixed(2)); // Update the totalBrutInvoice field
    }
    
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    function loadProjects(customer_id, selected_project_id = null) {
        if (!customer_id) return;

        $.get('{{ url('customer-dropdown') }}', { customer_id: customer_id }, function(data) {
            const projectSelect = $('#projectId');
            projectSelect.empty();
            projectSelect.append('<option value="">Please choose one</option>');

            if (data.length === 0) {
                projectSelect.append('<option value="">No projects found</option>');
                return;
            }

            $.each(data, function(index, project) {
                const selected = project.id == selected_project_id ? 'selected' : '';
                projectSelect.append('<option value="' + project.id + '" ' + selected + '>' + project.name + '</option>');
            });
        });
    }

    // Load projects for the current customer when the page loads
    const currentCustomerId = $('#customerID').val();
    const currentProjectId = '{{ $invoice->project_id }}';
    loadProjects(currentCustomerId, currentProjectId);

    // Reload projects when the customer changes
    $('#customerID').on('change', function() {
        const newCustomerId = $(this).val();
        loadProjects(newCustomerId);
    });
});
</script>


@stop