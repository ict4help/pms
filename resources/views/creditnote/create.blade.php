@extends('layouts.app')

@section('title', __('Credit Note | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\CreditNote::class))

<x-blade-header title="CreditNote" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('creditnote.store') }}">
    @csrf

    <div id="discountWarning" class="text-danger text-center fw-bold mt-2" style="display:none;">
        ⚠️ Discount too high! Credit total exceeds the Invoice Due Amount. Check the Credit Notes status. Maybe they are Open and you should Close them (Apply to Invoice)
    </div>

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-3 col-xlg-3 text-center mb-2">Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="invoiceID">{{ __('Invoice') }}</label>
                        <select class="form-select" name="invoice_id" value="{{ old('invoice_id') }}" id="invoiceID" aria-label="invoiceID" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($invoices as $invoice) <option value="{{ $invoice->id }}">{{ $invoice->invoice_number }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteDate">{{ __('Credit Note Date') }}</label>
                        <input type="date" name="creditnotedate" value="{{ old('creditnotedate') }}" id="creditnoteDate" class="form-control" aria-label="Credit NoteDate" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteTypeCode">{{ __('Type Code') }}</label>
                        <select class="form-select" name="typecode" id="creditnoteTypeCode" aria-label="creditnoteTypeCode" required="true">
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            <option value="380">{{ __('380 - Sales Invoice') }}</option>
                            <option value="381">{{ __('381 - Cancellation Invoice or Credit Note') }}</option>
                            <option value="384">{{ __('384 - Corrected Invoice') }}</option>
                            <option value="389">{{ __('389 - Self-Invoice') }}</option>
                            <option value="751">{{ __('751 - Self-Invoice') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="descriptionCode">{{ __('Description Code') }}</label>
                        <select class="form-select" name="descriptioncode" id="descriptionCode" aria-label="descriptionCode" required="true">
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            <option value="3">{{ __('3 - Invoice issue date') }}</option>
                            <option value="35">{{ __('35 - Actual delivery date') }}</option>
                            <option value="432">{{ __('432 - Payment date') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteStatus">{{ __('Status') }}</label>
                        <input type="text" name="status" value="Open" id="creditnoteStatus" class="form-control" aria-label="creditnoteStatus" readonly>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="creditnoteNote">{{ __('Note') }}</label>
                        <textarea type="textarea" name="note" value="{{ old('note') }}" id="creditnoteNote" class="form-control" aria-label="creditnoteNote" placeholder="This will be visible in the Credit Note footer page." required rows="5"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-9 col-xlg-9 text-center">Add Items<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 p-4 mb-2">
                        <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button>
                        @include('creditnote.creditnoteitemaddrow')
                    </div>
                </div>
                <div class="row p-4">
                    <div class="col-sm-12">Credit Note Total Update<hr>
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

                        <div class="row">
                            <div class="col-sm-12 p-4 mb-2 text-end">
                                <label>Invoice Due Amount:</label>
                                <input type="text" id="dueAmountInvoice" class="text-end text-white bg-danger dueamountinvoice" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
        <a href="{{ route('creditnote.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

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

@section('scripts')

<script type="text/javascript" >

    $('#exampleCreditNoteItemAddRow').DataTable({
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

<script>
    let totalnetDB = 0;
    let totalvatDB = 0;
    let totalbrutDB = 0;
    let dueAmount = 0;
    let allowSave = true;
</script>

<script>
$(document).ready(function () {
    let itemsCache = {}; // cache for invoice items
    let currentInvoiceItems = []; // store items for the selected invoice
    let i = 1;

    // When invoice is selected
    $('#invoiceID').on('change', function () {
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

        // === Load invoice due amount (remaining) ===
        $.get("{{ url('/creditnote-invoiceselection-due') }}/" + invoiceId, function (data) {
            $('#dueAmountInvoice').val(parseFloat(data.due_amount_invoice).toFixed(2));
            dueAmount     = parseFloat(data.due_amount_invoice) || 0;
            totalnetDB    = parseFloat(data.totalnet) || 0; // Fetch service fee from Controller
            totalvatDB    = parseFloat(data.totalvat) || 0;
            totalbrutDB   = parseFloat(data.totalbrut) || 0;

            // Recalculate totals now that DB values are available
            calculateTotals();
        });
    });

    // Add new row
    $('#add').click(function() {
        i++;
        let newRow = $(`
            <tr id="row${i}">

                <td data-label="">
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
                    <input type="text" name="qty[]" class="form-control qty" readonly>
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
        $('#exampleCreditNoteItemAddRow tbody').append(newRow);

        // Populate the new row select
        if (currentInvoiceItems.length > 0) {
            populateItems(newRow.find('.item-select'));
        }
    });

    // Remove a row
    $(document).on('click', '.btn_remove', function(){  
        const button_id = $(this).attr("id");  
        $('#row' + button_id).remove();
        calculateTotals();
    });

    // When item is selected in any row
    $(document).on('change', '[name="item_id[]"]', function(e){
        var item_id1 = $(this).val(); // Selected ID
        var row = $(this).closest('tr'); // Find the current row
        var invoiceId = $('#invoiceID').val(); // Get invoice id from the invoice selection 

        // Perform AJAX call
        $.get('{{ url('itemid-dropdown') }}?item_id=' + item_id1, function(data) {
            if (data.error) { alert(data.error); return; } // Show error if item is not found

            row.find('[name="item_code[]"]').val(data.item_code);
            row.find('[name="tax_id[]"]').val(data.tax_id);
            row.find('[name="price[]"]').val(data.price).trigger('input');
            row.find('[name="unit_id[]"]').val(data.unit_id);
            row.find('[name="unitname[]"]').val(data.unitname);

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
    });

    function calculateTotals() {
        let totalNet = 0, totalVAT = 0, totalBrut = 0;

        $('#exampleCreditNoteItemAddRow tr').each(function(){
            const row = $(this);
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

        // ❗ Prevent exceeding remaining due amount
        if (totalBrut > dueAmount) {
            $('#discountWarning').show();
            allowSave = false;   // ❌ Block saving
        } else {
            $('#discountWarning').hide();
            allowSave = true;    // ✅ Allow saving
        }

        // Update UI totals
        $('#totalnetupdated').val(totalNet.toFixed(2));
        $('#totalvatupdated').val(totalVAT.toFixed(2));
        $('#totalbrutupdated').val(totalBrut.toFixed(2));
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

    // Populate a single select with items, optionally preselect oldValue
    function populateItems($select, oldValue = null){
        let currentVal = $select.val() || oldValue;
        $select.empty().append('<option value="" disabled>Select...</option>');

        currentInvoiceItems.forEach(function(item){
            let selectedAttr = (currentVal && item.item_id == currentVal) ? ' selected' : '';
            $select.append('<option value="' + item.item_id + '"' + selectedAttr + '>' + item.item_name + '</option>');
        });

        if (!currentVal) $select.val(""); // show placeholder
    }
});

// ❗ BLOCK SAVE if totalBrut exceeds dueAmount
$('form').on('submit', function (e) {
    if (!allowSave) {
        e.preventDefault();
        alert("Total Credit Note amount cannot exceed remaining Due Amount!");
        return false;
    }
});
</script>

@endsection
