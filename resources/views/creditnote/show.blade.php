@extends('layouts.app')

@section('title', __('Credit Note | View'))

@section('content')

@if(App\Models\CreditNote::isAdmin())

<div class="container-fluid shadow p-4 text-start"> 

    <div class="text-left fs-4"><b>{{ __('Credit Note') }} | {{ __('View') }}</b><button class="btn btn-sm btn-dark text-white float-end"><a href="{{ route('creditnote.generatePDF',[$creditnote->id]) }}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('EXPORT PDF') }}</b></a></button></div><hr>

    <div class="row">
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
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')

<script type="text/javascript" >

    $('#examplecreditnoteItemAddRow').DataTable({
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
    let itemsCache = {}; // cache for invoice items
    let currentInvoiceItems = []; // store items for the selected invoice
    var i = 1;
    var totalnetDB = {{ $totalnet }}; // Fetch service fee from backend
    var totalvatDB = {{ $totalvat }};
    var totalbrutDB = {{ $totalbrut }};

    // ✅ On page load (edit mode)
    let initialInvoiceId = $('#invoiceID').val();
    if (initialInvoiceId) {
        loadInvoiceItems(initialInvoiceId);
    }

    /*// ✅ On invoice change
    $('#invoiceID').on('change', function () {
        loadInvoiceItems($(this).val());
    });*/

    function loadInvoiceItems(invoiceId) {
        if (!invoiceId) return;

        if (itemsCache[invoiceId]) {
            currentInvoiceItems = itemsCache[invoiceId];
            populateAllRows();
        } else {
            $.get("{{ url('/creditnote') }}/" + invoiceId + "/items", function (data) {
                itemsCache[invoiceId] = data;
                currentInvoiceItems = data;
                populateAllRows();
            });
        }
    }

    // Function to populate items into all existing rows
    function populateAllRows() {
        $('.item-select').each(function () {
            let $select = $(this);
            let currentVal = $select.data('selected') || $select.val();

            $select.empty().append('<option value="" disabled>Select...</option>');

            currentInvoiceItems.forEach(function (item) {
                $select.append(
                    '<option value="' + item.item_id + '">' + item.item_name + '</option>'
                );
            });

            // restore old selection if available
            if (currentVal && currentInvoiceItems.some(x => x.item_id == currentVal)) {
                $select.val(currentVal);
            } else {
                $select.val('');
            }
        });
    }

    // Add new row
    $('#add').click(function() {
        i++;
        let newRow = $(`
            <tr id="row${i}">
                <th><button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove"><i class="bi bi-x-square"></i></button></th>
                <th>
                    <select class="form-select item-select" name="item_id[]" aria-label="itemId" disabled>
                        <option value="" disabled selected>Select...</option>
                    </select>
                </th>
                <th><input type="text" name="item_code[]" class="form-control item_code" disabled></th>
                <th><input type="text" name="tax_id[]" class="form-control tax_id" disabled></th>
                <th><input type="text" name="price[]" class="form-control price" disabled></th>
                <th>
                    <input type="hidden" name="unit_id[]" class="form-control unit_id">
                    <input type="text" name="unitname[]" class="form-control unitname" disabled>
                </th>
                <th><input type="number" step="any" min="0" name="qty[]" class="form-control qty" disabled></th>
                <th><input type="number" step="any" min="0" value="0" name="discount[]" class="form-control discount" disabled></th>
                <th><input type="text" name="subtotal[]" class="form-control subtotal" disabled></th>
                <th><input type="text" name="subtotalvat[]" class="form-control subtotalvat" disabled></th>
                <th><input type="text" name="subtotalbrut[]" class="form-control subtotalbrut" disabled></th>
            </tr>
        `);
        $('#examplecreditnoteItemAddRow tbody').append(newRow);

        // Populate the new row select
        if (currentInvoiceItems.length > 0) {
            populateAllRows(newRow.find('.item-select'));
        }
    });

    // Remove a row
    $(document).on('click', '.btn_remove', function(){  
        const buttonId = $(this).attr("id");  
        $('#row' + buttonId).remove();  
        // Update the total when a row is removed
        calculateTotals();
        /*calculateTotalNetUpdated();
        calculateTotalVATUpdated();
        calculateTotalBrutUpdated();*/
    });

    // Populate item details dynamically
    $(document).on('change', '[name="item_id[]"]', function(e){
        var item_id1 = $(this).val(); // Selected ID
        var row = $(this).closest('tr'); // Find the current row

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

            // ✅ set max discount based on price
            row.find('[name="discount[]"]').attr('max', data.price);

        }).fail(function(xhr) {
            alert("Error: " + xhr.responseText); // Display error message
        });
    });

    // Update subtotal, totalnet and totalbrut dynamically
    $(document).on('input change', '.price, .qty, .discount', function(){
        calculateTotals();
        // calculateSubtotals();
        /*calculateTotalNetUpdated();
        calculateTotalVATUpdated();
        calculateTotalBrutUpdated();*/
    });

    function calculateTotals(){
        let totalNet = 0, totalVAT = 0, totalBrut = 0;
        $('#examplecreditnoteItemAddRow tr').each(function(){
            const row = $(this);
            const price = parseFloat(row.find('.price').val()) || 0;
            const qty = parseFloat(row.find('.qty').val()) || 0;
            const discount = parseFloat(row.find('.discount').val()) || 0;
            const tax = parseFloat(row.find('.tax_id').val()) || 0;

            const subtotal = discount;
            const subtotalVAT = subtotal * tax / 100;
            const subtotalBrut = subtotal + subtotalVAT;

            row.find('.subtotal').val(subtotal.toFixed(2));
            row.find('.subtotalvat').val(subtotalVAT.toFixed(2));
            row.find('.subtotalbrut').val(subtotalBrut.toFixed(2));

            totalNetUpdated = subtotal;
            totalVATUpdated = subtotalVAT;
            totalBrutUpdated = subtotalBrut;

            totalNet = subtotal + totalnetDB;
            totalVAT = subtotalVAT + totalvatDB;
            totalBrut = subtotalBrut + totalbrutDB;
        });

        $('#totalnetupdated').val(totalNetUpdated.toFixed(2));
        $('#totalvatupdated').val(totalVATUpdated.toFixed(2));
        $('#totalbrutupdated').val(totalBrutUpdated.toFixed(2));

        $('#totalNetCreditNote').val(totalNet.toFixed(2));
        $('#totalVATCreditNote').val(totalVAT.toFixed(2));
        $('#totalBrutCreditNote').val(totalBrut.toFixed(2));
    }

    // When typing discount no more than price value
    $(document).on('input', '[name="discount[]"]', function() {
        let row = $(this).closest('tr');
        let discount = parseFloat($(this).val()) || 0;
        let price = parseFloat(row.find('[name="price[]"]').val()) || 0;

        if (discount > price) {
            discount = price;
            $(this).val(discount.toFixed(2)); // ✅ clamp to price
        }
    });
    
});
</script>

@stop