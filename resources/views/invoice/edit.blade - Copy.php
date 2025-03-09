@extends('layouts.app')

@section('content')

<?php use App\Models\Invoice;?>

@if(Invoice::isAdmin())

<title>{{ __('Invoice') }}</title>

<div class="container-fluid shadow p-4 text-start"> 

    <div class="text-left fs-4"><b>{{ __('Invoice') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('invoice.update', $invoices->id) }}">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-3 col-xlg-3 text-center mb-2">Invoice Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyId">{{ __('Company') }}</label>
                        <select class="form-select" name="company_id" id="companyId" aria-label="companyId" required="true">
                            <option value="{{ $invoices->company_id }}" selected>{!! $invoices->invoiceCompany['name'] ?? ''!!}</option>
                            @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="supplierId">{{ __('Supplier') }}</label>
                        <select class="form-select" name="supplier_id" id="supplierId" aria-label="supplierId" required="true">
                            <option value="{{ $invoices->supplier_id }}" selected>{!! $invoices->invoiceSupplier['name'] ?? ''!!}</option>
                            @foreach($suppliers as $supplier) <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="customerId">{{ __('Customer') }}</label>
                        <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" required="true">
                            <option value="{{ $invoices->customer_id }}" selected>{!! $invoices->invoiceCustomer['name'] ?? ''!!}</option>
                            @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="projectId">{{ __('Project') }}</label>
                        <select class="form-select" name="project_id" id="projectId" aria-label="projectId" required="true">
                            <option value="{{ $invoices->project_id }}" selected>{!! $invoices->invoiceProject['name'] ?? ''!!}</option>
                            @foreach($projects as $project) <option value="{{ $project->id }}">{{ $project->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <!-- <label class="input-group mb-1" for="invoiceNumber">{{ __('Invoice Number') }}</label> -->
                        <input type="text" name="invoice_number" value="{{ $invoices->invoice_number }}" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" readonly>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="invoiceDate">{{ __('Invoice Date') }}</label>
                        <input type="date" name="invoicedate" value="{{ $invoices->invoicedate }}" id="invoiceDate" class="form-control" aria-label="invoiceDate" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="dueDate">{{ __('Due Date') }}</label>
                        <input type="date" name="duedate" value="{{ $invoices->duedate }}" id="dueDate" class="form-control" aria-label="dueDate" required>
                    </div>

                    <div class="col-sm-12 mb-5">
                        <label class="input-group mb-1" for="InvoiceTypeCode">{{ __('Invoice Type Code') }}</label>
                        <select class="form-select" name="typecode" id="InvoiceTypeCode" aria-label="InvoiceTypeCode" required="true">
                            <option value="{{ $invoices->typecode }}" selected>{{ $invoices->typecode }}</option>
                            <option value="380">{{ __('380 - Sales invoice') }}</option>
                            <option value="381">{{ __('381 - Cancellation invoice or credit note') }}</option>
                            <option value="384">{{ __('384 - Corrected invoice') }}</option>
                            <option value="389">{{ __('389 - Self-invoice') }}</option>
                            <option value="751">{{ __('751 - Self-invoice') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-5">
                        <label class="input-group mb-1" for="DescriptionCode">{{ __('Description Code') }}</label>
                        <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode" required="true">
                            <option value="{{ $invoices->descriptioncode }}" selected>{{ $invoices->descriptioncode }}</option>
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            <option value="3">{{ __('3 - Invoice issue date') }}</option>
                            <option value="35">{{ __('35 - Actual delivery date') }}</option>
                            <option value="432">{{ __('432 - Payment date') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-2">
                        <!-- <label class="input-group mb-1" for="statusInvoice">{{ __('Status') }}</label> -->
                        <select class="form-select" name="status" id="statusInvoice" aria-label="statusInvoice" required="true">
                            <option value="{{ $invoices->status }}" selected>{{ $invoices->status }}</option>
                            <option value="Draft">{{ __('Draft') }}</option>
                            <option value="Overdue">{{ __('Overdue') }}</option>
                            <option value="Unpaid">{{ __('Unpaid') }}</option>
                            <option value="Paid">{{ __('Paid') }}</option>
                            <option value="Cancelled">{{ __('Cancelled') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="noteInvoice">{{ __('Note') }}</label>
                        <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" required rows="5">{{ $invoices->note }}</textarea>
                    </div>
                </div>
            </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger">Cancel</a>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-9 col-xlg-9 text-center">Add New Items<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 p-4 mb-2">
                        <!-- <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button> -->
                        @include('invoice.invoiceitemaddrow')
                        
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        Total net:
                    </div>
                    <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                        {{ $currency }}{{ $totalnet }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        VAT:
                    </div>
                    <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                        {{ $currency }}{{ $totalvat }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-10 p-4 mb-2 text-end">
                        Total brut:
                    </div>
                    <div class="col-sm-2 p-4 mb-2 text-end border-bottom">
                        {{ $currency }}{{ $totalbrut }}
                    </div>
                </div>
                <div>
                    <label>Total:</label>
                    <input type="text" id="total" readonly>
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

                    <!-- <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button> -->
                    
                </div>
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

<script type="text/javascript" >

    $('#exampleInvoiceItemAddRow').DataTable({
    layout: {
      topStart: {
          //buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    columnDefs: [{ width: '4%', targets: 0 }, { width: '15%', targets: 1 }, { width: '15%', targets: 2 }, { width: '8%', targets: 3 }, { width: '10%', targets: 4 }, { width: '8%', targets: 5 }, { width: '10%', targets: 6 }, { width: '8%', targets: 7 }, { width: '8%', targets: 8 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript"> 

    $(document).ready(function(){  
        var i=1;

        // Handle adding new rows
        $('#add').click(function(){  
           i++;

           $('#exampleInvoiceItemAddRow').append('<tr id="row'+i+'"><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove"><i class="bi bi-x-square"></i></button></td><th><select class="form-select" name="item_id[]" id="itemId" aria-label="itemId" required="true"><option value="" disabled selected>{{ __("Select...") }}</option>@foreach($items as $item) <option value="{{ $item->id }}">{{ $item->item_name }}</option>@endforeach</select></th><th><input type="text" name="item_code[]" id="itemCode" class="form-control" aria-label="itemCode" readonly></th><th><input type="text" name="tax_id[]" id="taxId" class="form-control" aria-label="taxId" readonly></th><th><input type="text" name="price[]" id="priceItem" class="form-control" aria-label="priceItem" readonly></th><th><input type="text" name="unit[]" id="unitItem" class="form-control" aria-label="unitItem" readonly></th><th><input type="number" name="qty[]" id="qtyItem" class="form-control" aria-label="qtyItem" required></th><th><input type="number" name="discount[]" id="discountItem" class="form-control" aria-label="discountItem" required></th><th><input type="text" name="subtotal" id="subtotalItem" class="form-control subtotal" aria-label="subtotalItem" disabled></th></tr>');  
        });

        // Handle row removal
        $(document).on('click', '.btn_remove', function(){  
           var button_id = $(this).attr("id");
           //console.log(button_id);  
           $('#row'+button_id+'').remove();  
        });

    });

</script>

<script type="text/javascript">      

$(document).on('change', '[name="item_id[]"]', function(e){
    var item_id1 = $(this).val(); // ID-ul selectat
    var row = $(this).closest('tr'); // Găsește rândul curent

    // Perform the AJAX call
    $.get('{{url('itemid-dropdown')}}?item_id=' + item_id1, function(data){
        row.find('[name="item_code[]"]').val(''); // Resetare celule
        row.find('[name="tax_id[]"]').val('');
        row.find('[name="price[]"]').val('');
        row.find('[name="unit[]"]').val('');

        // Actualizare valori cu datele primite
        $.each(data, function(create, pathObj){
            row.find('[name="item_code[]"]').val(pathObj.item_code);
            row.find('[name="tax_id[]"]').val(pathObj.tax_id);
            row.find('[name="price[]"]').val(pathObj.price);
            row.find('[name="unit[]"]').val(pathObj.unit);
        });
    });
});

</script>

<script>

$(document).on('change', 'input', function(event) {
    if (event.target.classList.contains('price') || event.target.classList.contains('qty')) {
        calculateSubtotals();
        calculateTotal();
    }
});

// Subtotal calculation
function calculateSubtotals() {
    const rows = document.querySelectorAll('#exampleInvoiceItemAddRow tbody tr');
    rows.forEach(row => {
        const price = parseFloat(row.querySelector('.price').value) || 0;
        const quantity = parseFloat(row.querySelector('.qty').value) || 0;
        const subtotal = price * quantity;
        row.querySelector('.subtotal').value = subtotal.toFixed(2);
    });
}

// Total calculation
function calculateTotal() {
    const subtotals = document.querySelectorAll('.subtotal');
    let total = 0;
    subtotals.forEach(subtotalField => {
        total += parseFloat(subtotalField.value) || 0;
    });
    document.getElementById('total').value = total.toFixed(2);
}

</script>

@stop