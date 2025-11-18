@extends('layouts.app')

@section('title', __('Invoice | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Invoice::class))

<x-blade-header title="Invoice" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('invoice.store') }}">
    @csrf

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-3 col-xlg-3 text-center mb-2">Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyId">{{ __('Company') }}</label>
                        <select class="form-select" name="company_id" id="companyId" aria-label="companyId" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="supplierId">{{ __('Supplier') }}</label>
                        <select class="form-select" name="supplier_id" id="supplierId" aria-label="supplierId" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($suppliers as $supplier) <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="customerId">{{ __('Customer') }}</label>
                        <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4" id="projectContentDiv">
                        <label class="input-group mb-1" for="projectId">{{ __('Project') }}</label>
                        <!-- <select class="form-select" name="project_id" id="projectId" aria-label="projectId" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($projects as $project) <option value="{{ $project->id }}">{{ $project->name }}</option>@endforeach
                        </select> -->
                        <select class="form-select" name="project_id" id="projectId" aria-label="projectId" required="true">
                            <option value="">{{ __('Select an option...') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="invoiceNumber">{{ __('Invoice Number') }}</label>
                        <input type="text" name="invoice_number" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" placeholder="INV-" disabled>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="invoiceDate">{{ __('Invoice Date') }}</label>
                        <input type="date" name="invoicedate" id="invoiceDate" class="form-control" aria-label="invoiceDate" required>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="dueDate">{{ __('Due Date') }}</label>
                        <input type="date" name="duedate" id="dueDate" class="form-control" aria-label="dueDate" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="InvoiceTypeCode">{{ __('Invoice Type Code') }}</label>
                        <select class="form-select" name="typecode" id="InvoiceTypeCode" aria-label="InvoiceTypeCode" required="true">
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            <option value="380">{{ __('380 - Sales invoice') }}</option>
                            <option value="381">{{ __('381 - Cancellation invoice or credit note') }}</option>
                            <option value="384">{{ __('384 - Corrected invoice') }}</option>
                            <option value="389">{{ __('389 - Self-invoice') }}</option>
                            <option value="751">{{ __('751 - Self-invoice') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="DescriptionCode">{{ __('Description Code') }}</label>
                        <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode" required="true">
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            <option value="3">{{ __('3 - Invoice issue date') }}</option>
                            <option value="35">{{ __('35 - Actual delivery date') }}</option>
                            <option value="432">{{ __('432 - Payment date') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="statusInvoice">{{ __('Status') }}</label>
                        <input type="text" name="status" value="Unpaid" id="statusInvoice" class="form-control" aria-label="statusInvoice" readonly>
                        <!-- <select class="form-select" name="status" id="statusInvoice" aria-label="statusInvoice" required="true">
                            <option value="Draft">{{ __('Draft') }}</option>
                            <option value="Overdue">{{ __('Overdue') }}</option>
                            <option value="Unpaid">{{ __('Unpaid') }}</option>
                            <option value="Paid">{{ __('Paid') }}</option>
                            <option value="Cancelled">{{ __('Cancelled') }}</option>
                        </select> -->
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="paidInvoice">{{ __('Paid Amount') }}</label>
                        <input type="number" step="any" name="paid" value="0" id="paidInvoice" class="form-control" aria-label="paidInvoice" readonly>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="assignedTo">{{ __('Assigned To') }}</label>
                        <select class="form-select" name="assigned_to" id="assignedTo" aria-label="assignedTo" required="true">
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="noteInvoice">{{ __('Note') }}</label>
                        <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" placeholder="This will be visible in the Invoice footer page." required rows="5"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-9 col-xlg-9 text-center">Add Items<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 p-4 mb-2">
                        <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button>
                        @include('invoice.invoiceitemaddrow')
                    </div>
                </div>
                <div class="row p-4">
                    <div class="col-sm-12">Invoice Total Update<hr>
                        <div class="row">
                            <div class="col-sm-12 p-4 mb-2 text-end">
                                <label>Subtotal:</label>
                                <input type="text" id="totalnetupdated" class="text-end totalnetupdated" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 p-4 mb-2 text-end">
                                <label>VAT:</label>
                                <input type="text" id="totalvatupdated" class="text-end totalvatupdated" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 p-4 mb-2 text-end">
                                <label>Total:</label>
                                <input type="text" id="totalbrutupdated" class="text-end text-white bg-success totalbrutupdated" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
        <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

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
          buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
      }
    },
    pageLength: 100, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    columnDefs: [{ width: '4%', targets: 0 }, { width: '15%', targets: 1 }, { width: '15%', targets: 2 }, { width: '8%', targets: 3 }, { width: '10%', targets: 4 }, { width: '8%', targets: 5 }, { width: '7%', targets: 6 }, { width: '6%', targets: 7 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript"> 

$(document).ready(function() {
    var i = 1;

    // Butonul de adăugare a unui nou rând
    $('#add').click(function() {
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
                <input type="number" step="any" min="0" max="15" name="qty[]" class="form-control qty" required>
            </td>

            <td data-label="Discount">
                <input type="number" step="any" min="0" max="5" value="0" name="discount[]" class="form-control discount" required>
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


    // Ștergere rând
    /*$(document).on('click', '.btn_remove', function() {
        var button_id = $(this).attr("id");
        $('#row' + button_id).remove();
    });*/

    // Remove a row
    $(document).on('click', '.btn_remove', function(){  
        const button_id = $(this).attr("id");  
        $('#row' + button_id).remove();

        // Update the total when a row is removed
        calculateTotalNetUpdated();
        calculateTotalVATUpdated();
        calculateTotalBrutUpdated();
    });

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
        $('.subtotal').each(function() {
            const value = parseFloat($(this).val()) || 0;            
            totalnetupdated += value;            
        });

        $('#totalnetupdated').val(totalnetupdated.toFixed(2)); // Update the totalnetupdated field
    }

    // Function to calculate the totalvatupdated for all rows
    function calculateTotalVATUpdated() {
        let totalvatupdated = 0;
        $('.subtotalvat').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalvatupdated += value;
        });

        $('#totalvatupdated').val(totalvatupdated.toFixed(2)); // Update the totalvatupdated field
    }

    // Function to calculate the totalbrutupdated for all rows
    function calculateTotalBrutUpdated() {
        let totalbrutupdated = 0;
        $('.subtotalbrut').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalbrutupdated += value;
        });

        $('#totalbrutupdated').val(totalbrutupdated.toFixed(2)); // Update the totalbrutupdated field
    }
});

</script>

<script>
    window.onload = function() {
        $("#projectContentDiv").show();

        $('#customerId').on('change', function(e) {
            $("#projectContentDiv").show();
            var customer_id1 = e.target.value;

            // Ajax call
            $.get('{{url('customer-dropdown')}}?customer_id=' + customer_id1, function(data) {

                // Clear the existing options
                $('#projectId').empty();
                $('#projectId').append('<option value="">Please choose one</option>'); // Default option

                // Loop through data and append options
                $.each(data, function(create, pathObj) {
                    //var optionText = pathObj.name || pathObj.title || pathObj.invoice_number || pathObj.invoice_item; // Use name if available, otherwise fallback to title
                    // var firstColumnValue = Object.values(pathObj)[1]; // Get the value of the first property
                    //var optionText = pathObj.firstColumn || 'Fallback Value'; //firstColumn
                    $('#projectId').append('<option value="' + pathObj.id + '">' + pathObj.name + '</option>');
                });
            });
        });
    };
</script>

@stop