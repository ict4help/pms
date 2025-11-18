@extends('layouts.app')

@section('title', __('Credit Note | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\CreditNote::class))

<div class="shadow p-3 text-start">

    <div class="fs-4"><b>{{ __('Credit Note') }} | {{ __('Edit') }}</b><button class="btn btn-sm btn-dark text-white float-end"><a href="{{ route('creditnote.generatePDF',[$creditnote->id]) }}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('EXPORT PDF') }}</b></a></button></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('creditnote.update', $creditnote->id) }}">
    @csrf
    @method('PUT')

    <div id="discountWarning" class="text-danger text-center fw-bold mt-2" style="display:none;">
        ⚠️ Discount too high! Credit total exceeds paid amount wich is {{$remainAmount}}.
    </div>
    <!-- ✅ Hidden field that connects Credit Note to its Invoice -->
    <input type="hidden" id="invoice_id" value="{{ $creditnote->invoice_id ?? $invoice->id ?? '' }}">

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-3 col-xlg-3 text-center mb-2">Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteNumber">{{ __('Credit Note Number') }}</label>
                        <input type="text" name="creditnote_number" value="{{ $creditnote->creditnote_number }}" id="creditnoteNumber" class="form-control" aria-label="creditnoteNumber" readonly>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="invoiceID">{{ __('Invoice') }}</label>
                        <input type="text" value="{{ $creditnote->creditnoteInvoice->invoice_number }}" class="form-control" aria-label="invoiceID" readonly>
                        <!-- Hidden: sends invoice_id in the form -->
                        <input type="text" name="invoice_id" hidden value="{{ $creditnote->creditnoteInvoice->id }}" id="invoiceID" class="form-control" aria-label="invoiceID">
                        <!-- <select class="form-select" name="invoice_id" value="{{ $creditnote->creditnoteInvoice['invoice_number'] }}" id="invoiceID" aria-label="invoiceID" required></select> -->
                        <!-- <select class="form-select" name="invoice_id" id="invoiceID" aria-label="invoiceID" required>
                            @foreach($invoices as $invoice)
                                <option value="{{ $invoice->id }}"
                                    @if($invoice->id == $creditnote->creditnoteInvoice['id']) selected @endif>
                                    {{ $invoice->invoice_number }}
                                </option>
                            @endforeach
                        </select> -->
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteDate">{{ __('Credit Note Date') }}</label>
                        <input type="date" name="creditnotedate" value="{{ old('creditnotedate', $creditnote->creditnotedate ?? '') }}" id="creditnoteDate" class="form-control" aria-label="creditnoteDate" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteTypeCode">{{ __('Type Code') }}</label>
                        <select class="form-select" name="typecode" id="creditnoteTypeCode" aria-label="creditnoteTypeCode" required>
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
                        <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode" required>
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
                        <input type="text" name="status" value="{{ old('status', $creditnote->status ?? '') }}" id="creditnoteStatus" class="form-control" aria-label="creditnoteStatus" readonly>
                    </div>                    

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="notecreditnote">{{ __('Note') }}</label>
                        <textarea type="textarea" name="note" id="notecreditnote" class="form-control" aria-label="notecreditnote" placeholder="This will be visible in the creditnote footer page." required rows="5">{{ old('note', $creditnote->note ?? '') }}</textarea>
                    </div>
                </div>
            </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('creditnote.index') }}" class="btn btn-sm btn-danger">Cancel</a>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-9 col-xlg-9 text-center">Add Items<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 p-4 mb-2">
                        <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button>
                        <table id="exampleCreditNoteItemAddRow" class="display" style="width:100%">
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
                                + {{ $totalnet }} <input type="text" id="totalNetCreditNote" class="text-end totalNetCreditNote" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <label>VAT:</label>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start">
                                <input type="text" id="totalvatupdated" class="text-end totalvatupdated" readonly>
                                + {{ $totalvat }} <input type="text" id="totalVATCreditNote" class="text-end totalVATCreditNote" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <label>Total:</label>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start">
                                <input type="text" id="totalbrutupdated" class="text-end totalbrutupdated" readonly>
                                + {{ $totalbrut }} <input type="text" id="totalBrutCreditNote" class="text-end text-white bg-success totalBrutCreditNote" readonly>
                            </div>
                        </div>

                        @if($customersid->currency_position == 'Before')
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>Amount: {{ $customersid->customerCurrency->currencysymbol }} {{ $amount_due }}</b>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start text-danger border-bottom"> 
                                <b class="text-success">{{ $customersid->customerCurrency->currencysymbol }} {{ $amount_due }}</b>
                            </div>
                        </div>
                        @else           
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>Amount:</b>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom"> 
                                <b class="text-success"> {{ $amount_due }} {{ $customersid->customerCurrency->currencysymbol }}</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>Invoice Due Amount:</b>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom"> 
                                <b class="text-danger"> {{ $remainAmount }} {{ $customersid->customerCurrency->currencysymbol }}</b>
                            </div>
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
                    
                    @include('creditnote.creditnoteitem')
                    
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
    /* MOBILE LAYOUT FOR CREDIT NOTE TABLE */
@media (max-width: 1080px) {

    /* Entire table becomes block */
    #exampleCreditNoteItemAddRow {
        display: block;
        width: 100%;
    }

    /* Hide table header */
    #exampleCreditNoteItemAddRow thead {
        display: none;
    }

    /* Each row becomes a card */
    #exampleCreditNoteItemAddRow tbody,
    #exampleCreditNoteItemAddRow tr {
        display: block;
        width: 100%;
    }

    #exampleCreditNoteItemAddRow tr {
        background: #fff;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 10px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
    }

    /* Each cell becomes a row */
    #exampleCreditNoteItemAddRow td,
    #exampleCreditNoteItemAddRow th {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border: none;
        width: 100%;
    }

    /* Label comes from data-label="" attribute */
    #exampleCreditNoteItemAddRow td::before,
    #exampleCreditNoteItemAddRow th::before {
        content: attr(data-label);
        font-weight: bold;
        margin-right: 10px;
        min-width: 40%;
        text-align: left;
    }

    /* Inputs full width */
    #exampleCreditNoteItemAddRow input,
    #exampleCreditNoteItemAddRow select {
        width: 100% !important;
        max-width: 100%;
        margin-left: 10px;
    }

}
</style>
@stop

@section('javascript')

<script type="text/javascript" >

    $('#exampleCreditNoteItemAddRow').DataTable({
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

<script>
    const dueAmount = {{ $remainAmount }};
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

    // When invoice is selected
    /*$('#invoiceID').on('change', function () {
        let invoiceId = $(this).val();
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
    });*/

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
                <td data-label="Remove">
                    <button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove">
                        <i class="bi bi-x-square"></i>
                    </button>
                </td>

                <td data-label="Item">
                    <select class="form-select item-select" name="item_id[]" required>
                        <option value="" disabled selected>Select...</option>
                    </select>
                </td>

                <td data-label="Code">
                    <input type="text" name="item_code[]" class="form-control item_code" readonly>
                </td>

                <td data-label="Tax">
                    <input type="text" name="tax_id[]" class="form-control tax_id" readonly>
                </td>

                <td data-label="Price">
                    <input type="text" name="price[]" class="form-control price" readonly>
                </td>

                <td data-label="Unit">
                    <input type="hidden" name="unit_id[]" class="unit_id">
                    <input type="text" name="unitname[]" class="form-control unitname" readonly>
                </td>

                <td data-label="Qty">
                    <input type="text" name="qty[]" class="form-control qty" readonly>
                </td>

                <td data-label="Discount">
                    <input type="number" step="any" min="0" value="0" name="discount[]" class="form-control discount" required>
                </td>

                <td data-label="Subtotal">
                    <input type="text" name="subtotal[]" class="form-control subtotal" readonly>
                </td>

                <td data-label="Subtotal VAT">
                    <input type="text" name="subtotalvat[]" class="form-control subtotalvat" readonly>
                </td>

                <td data-label="Subtotal BRUT">
                    <input type="text" name="subtotalbrut[]" class="form-control subtotalbrut" readonly>
                </td>
            </tr>
        `);
        $('#exampleCreditNoteItemAddRow tbody').append(newRow);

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

    // When item is selected in any row
    $(document).on('change', '[name="item_id[]"]', function(e){
        var item_id1 = $(this).val(); // Selected ID
        var row = $(this).closest('tr'); // Find the current row
        var invoiceId = $('#invoice_id').val(); // Get invoice id from hidden input or dropdown 

        // Perform AJAX call
        $.get('{{ url('itemid-dropdown') }}?item_id=' + item_id1, function(data) {
            if (data.error) { alert(data.error); return; } // Show error if item is not found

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

            // ✅ Set max discount based on price
            row.find('[name="discount[]"]').attr('max', data.price);
            
            // Get qty from invoice based on item selection
            if (invoiceId && item_id1) {
                $.get('{{ url('creditnote-invoice-item-qty') }}', { invoice_id: invoiceId, item_id: item_id1 })
                .done(function(qtyData) {
                    if (qtyData && qtyData.qty !== undefined) {
                        row.find('[name="qty[]"]').val(qtyData.qty);
                    } else {
                        row.find('[name="qty[]"]').val(0);
                    }
                })
                .fail(function () {
                    console.error('Error fetching qty for item.');
                });
            }

        }).fail(function(xhr) {
            alert("Error: " + xhr.responseText); // Display error message
        });
    });

    // Update subtotal, totalnet and totalbrut dynamically when qty, discount or price change
    $(document).on('input change', '.price, .qty, .discount', function(){
        calculateTotals();
        // calculateSubtotals();
        /*calculateTotalNetUpdated();
        calculateTotalVATUpdated();
        calculateTotalBrutUpdated();*/
    });

    function calculateTotals(){
        let totalNet = 0, totalVAT = 0, totalBrut = 0;
        $('#exampleCreditNoteItemAddRow tr').each(function(){
            const row = $(this);
            const price = parseFloat(row.find('.price').val()) || 0;
            // const qty = parseFloat(row.find('.qty').val()) || 0;
            const discount = parseFloat(row.find('.discount').val()) || 0;
            const tax = parseFloat(row.find('.tax_id').val()) || 0;

            const subtotal = discount;
            const subtotalVAT = subtotal * tax / 100;
            const subtotalBrut = subtotal + subtotalVAT;

            row.find('.subtotal').val(subtotal.toFixed(2));
            row.find('.subtotalvat').val(subtotalVAT.toFixed(2));
            row.find('.subtotalbrut').val(subtotalBrut.toFixed(2));

            totalNet += subtotal;
            totalVAT += subtotalVAT;
            totalBrut += subtotalBrut;
        });

        // Add existing totals from DB
        const totalNetCreditNote = totalNet + totalnetDB;
        const totalVATCreditNote = totalVAT + totalvatDB;
        const totalBrutCreditNote = totalBrut + totalbrutDB;

        // ✅ Prevent credit note going beyond paid amount
        if (totalBrutCreditNote > dueAmount) {
            // alert("⚠️ Discount too high! The credit note total exceeds the paid amount."); // This block the page
            $('#discountWarning').show();
            
            // Reset the last changed discount
            const lastDiscountInput = $(':focus');
            if (lastDiscountInput.hasClass('discount')) {
                lastDiscountInput.val(0);
            }

            // Recalculate again safely
            calculateTotals();
            return;
        }

        // ✅ Update totals if valid
        $('#totalnetupdated').val(totalNet.toFixed(2));
        $('#totalvatupdated').val(totalVAT.toFixed(2));
        $('#totalbrutupdated').val(totalBrut.toFixed(2));

        $('#totalNetCreditNote').val(totalNetCreditNote.toFixed(2));
        $('#totalVATCreditNote').val(totalVATCreditNote.toFixed(2));
        $('#totalBrutCreditNote').val(totalBrutCreditNote.toFixed(2));
    }

    // Function to calculate subtotal for each row
    /*function calculateSubtotals() {
        $('#exampleCreditNoteItemAddRow tr').each(function() {
            const row = $(this);
            const tax_id = parseFloat(row.find('.tax_id').val()) || 0;
            const price = parseFloat(row.find('.price').val()) || 0;
            const qty = parseFloat(row.find('.qty').val()) || 0;
            const discount = parseFloat(row.find('.discount').val()) || 0;

            const subtotal = (price * qty) - discount;
            const subtotalvat = (subtotal * tax_id) / 100;
            const subtotalbrut = subtotal + subtotalvat;

            row.find('.subtotal').val(subtotal.toFixed(2));
            row.find('.subtotalvat').val(subtotalvat.toFixed(2));
            row.find('.subtotalbrut').val(subtotalbrut.toFixed(2));
        });
    }*/

    // Function to calculate the totalnetupdated for all rows
    /*function calculateTotalNetUpdated() {
        let totalnetupdated = 0;
        let totalNetCreditNote = 0;
        $('.subtotal').each(function() {
            const value = parseFloat($(this).val()) || 0;            
            totalnetupdated += value;            
        });

        totalNetCreditNote = totalnetupdated + totalnetDB;

        $('#totalnetupdated').val(totalnetupdated.toFixed(2)); // Update the totalnetupdated field
        $('#totalNetCreditNote').val(totalNetCreditNote.toFixed(2)); // Update the totalNetCreditNote field
    }*/

    // Function to calculate the totalvatupdated for all rows
    /*function calculateTotalVATUpdated() {
        let totalvatupdated = 0;
        let totalVATCreditNote = 0;
        $('.subtotalvat').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalvatupdated += value;
        });

        totalVATCreditNote = totalvatupdated + totalvatDB;

        $('#totalvatupdated').val(totalvatupdated.toFixed(2)); // Update the totalvatupdated field
        $('#totalVATCreditNote').val(totalVATCreditNote.toFixed(2)); // Update the totalVATCreditNote field
    }*/

    // Function to calculate the totalbrutupdated for all rows
    /*function calculateTotalBrutUpdated() {
        let totalbrutupdated = 0;
        let totalBrutCreditNote = 0;
        $('.subtotalbrut').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalbrutupdated += value;
        });

        totalBrutCreditNote = totalbrutupdated + totalbrutDB;

        $('#totalbrutupdated').val(totalbrutupdated.toFixed(2)); // Update the totalbrutupdated field
        $('#totalBrutCreditNote').val(totalBrutCreditNote.toFixed(2)); // Update the totalBrutCreditNote field
    }

    // Initial population if old invoice was selected
    if ($('#invoiceID').val()) {
        $('#invoiceID').trigger('change');
    }*/

    // When typing discount no more than price value
    /*$(document).on('input', '[name="discount[]"]', function() {
        let row = $(this).closest('tr');
        let discount = parseFloat($(this).val()) || 0;
        let price = parseFloat(row.find('[name="price[]"]').val()) || 0;

        if (discount > price) {
            discount = price;
            $(this).val(discount.toFixed(2)); // ✅ clamp to price
        }
    });*/
    
});
</script>

@stop