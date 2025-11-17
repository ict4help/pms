@extends('layouts.app')

@section('title', __('Credit Note | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\CreditNote::class))

<x-blade-header title="CreditNote" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('creditnote.store') }}">
    @csrf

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
                        <label class="input-group mb-2" for="paymentDue">{{ __('Payment Due') }}</label>
                        <input type="text" id="paymentDue" class="form-control text-danger" aria-label="paymentDue" readonly>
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
$(document).ready(function () {
    let itemsCache = {}; // cache for invoice items
    let currentInvoiceItems = []; // store items for the selected invoice
    let i = 1;

    // Laravel old values
    let oldItems = @json(old('item_id', []));
    let oldQty = @json(old('qty', []));
    let oldDiscount = @json(old('discount', []));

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
    });

    // Add new row
    $('#add').click(function() {
        i++;
        let newRow = $(`
            <tr id="row${i}">
                <th><button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove"><i class="bi bi-x-square"></i></button></th>
                <th>
                    <select class="form-select item-select" name="item_id[]" aria-label="itemId" required>
                        <option value="" disabled selected>Select...</option>
                    </select>
                </th>
                <th><input type="text" name="item_code[]" class="form-control item_code" readonly></th>
                <th><input type="text" name="tax_id[]" class="form-control tax_id" readonly></th>
                <th><input type="text" name="price[]" class="form-control price" readonly></th>
                <th>
                    <input type="hidden" name="unit_id[]" class="form-control unit_id">
                    <input type="text" name="unitname[]" class="form-control unitname" readonly>
                </th>
                <th><input type="number" step="any" min="0" name="qty[]" class="form-control qty" required></th>
                <th><input type="number" step="any" min="0" value="0" name="discount[]" class="form-control discount" required></th>
                <th><input type="text" name="subtotal[]" class="form-control subtotal" readonly></th>
                <th><input type="text" name="subtotalvat[]" class="form-control subtotalvat" readonly></th>
                <th><input type="text" name="subtotalbrut[]" class="form-control subtotalbrut" readonly></th>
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
        let itemId = $(this).val();
        let row = $(this).closest('tr');
        $.get('{{ url('itemid-dropdown') }}?item_id=' + itemId, function(data){
            if (data.error) { alert(data.error); return; }

            row.find('[name="item_code[]"]').val(data.item_code);
            row.find('[name="tax_id[]"]').val(data.tax_id);
            row.find('[name="price[]"]').val(data.price).trigger('input');
            row.find('[name="unit_id[]"]').val(data.unit_id);
            row.find('[name="unitname[]"]').val(data.unitname);
        });

        // ✅ set max discount based on price
        // row.find('[name="discount[]"]').attr('max', data.price);
    });

    // Recalculate totals when qty, discount or price change
    // $(document).on('input change', '.price, .qty, .discount', function(){
    /*$(document).on('input change', '.discount', function(){ // We count only discount for Total
        let discount = parseFloat($(this).val()) || 0;
        let paymentDue = parseFloat($('#paymentDue').val()) || 0;

        if (discount > paymentDue) {
            discount = paymentDue;
            $(this).val(discount.toFixed(2));
        }
        calculateTotals();
    });*/

    $(document).on('input change', '.discount', function(){ // We count only discount for Total
        let row = $(this).closest('tr');
        let discount = parseFloat($(this).val()) || 0;

        // recalculăm prima dată rândul
        updateRowTotals(row);

        // apoi verificăm totalul general
        enforcePaymentDueLimit(this);
    });

    function enforcePaymentDueLimit(discountInput) {
        const paymentDue = parseFloat($('#paymentDue').val()) || 0;

        let totalBrut = calculateTotals();

        if (totalBrut <= paymentDue) {
            return; // totul este ok
        }

        // depășit -> ajustăm discountul din acest rând
        const row = $(discountInput).closest('tr');
        const tax = parseFloat(row.find('.tax_id').val()) || 0;

        // cât brut trebuie să scădem
        const over = totalBrut - paymentDue;

        // brut = discount + discount*tax/100
        // discount = brut / (1 + tax%)
        const overNet = over / (1 + tax / 100);

        let oldDiscount = parseFloat($(discountInput).val()) || 0;
        let newDiscount = oldDiscount - overNet;

        if (newDiscount < 0) newDiscount = 0;

        $(discountInput).val(newDiscount.toFixed(2));

        updateRowTotals(row);
        calculateTotals();
    }

    function updateRowTotals(row) {
        const discount = parseFloat(row.find('.discount').val()) || 0;
        const tax = parseFloat(row.find('.tax_id').val()) || 0;

        const subtotal = discount;
        const subtotalVAT = subtotal * tax / 100;
        const subtotalBrut = subtotal + subtotalVAT;

        row.find('.subtotal').val(subtotal.toFixed(2));
        row.find('.subtotalvat').val(subtotalVAT.toFixed(2));
        row.find('.subtotalbrut').val(subtotalBrut.toFixed(2));
    }

    function calculateTotals(){
        let totalNet = 0, totalVAT = 0, totalBrut = 0;
        $('#exampleCreditNoteItemAddRow tr').each(function(){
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

            totalNet += subtotal;
            totalVAT += subtotalVAT;
            totalBrut += subtotalBrut;
        });

        $('#totalnetupdated').val(totalNet.toFixed(2));
        $('#totalvatupdated').val(totalVAT.toFixed(2));
        $('#totalbrutupdated').val(totalBrut.toFixed(2));
    }

    // Populate all item-selects in table and restore old values
    function populateAllRows() {
        $('#exampleCreditNoteItemAddRow tbody tr').each(function(index){
            let $select = $(this).find('.item-select');
            let oldValue = oldItems[index] ?? null;

            populateItems($select, oldValue);

            // Restore qty & discount if old values exist
            // $(this).find('[name="qty[]"]').val(oldQty[index] ?? 0);
            $(this).find('[name="discount[]"]').val(oldDiscount[index] ?? 0);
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

    // Initial population if old invoice was selected
    if ($('#invoiceID').val()) {
        $('#invoiceID').trigger('change');
    }

    // When typing discount no more than price value
    //We don't use this since we count the discount based on the paymentDue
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const invoiceSelect = document.getElementById('invoiceID');
    const paymentDueInput = document.getElementById('paymentDue');

    // URL template uses route() with a placeholder
    const urlTemplate = "{{ route('creditnote.invoiceDue', ['id' => 'INVOICE_ID']) }}";

    invoiceSelect.addEventListener('change', function() {
        const invoiceId = this.value;
        if (!invoiceId) return;

        // Replace placeholder with real invoice id
        const url = urlTemplate.replace('INVOICE_ID', invoiceId);

        fetch(url)
            .then(response => response.json())
            .then(data => {
                paymentDueInput.value = data.due.toFixed(2);
            })
            .catch(err => console.error(err));
    });
});
</script>


@endsection
