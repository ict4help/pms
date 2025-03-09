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
        <tr id="row0">
            <th>
                <button type="button" name="remove" id="0" class="btn btn-danger btn_remove"><i class="bi bi-x-square"></i>
            </th>
            <th>
                <!-- <input type="text" name="item_id" id="itemId" class="form-control" aria-label="itemId"> -->
                <select class="form-select" name="item_id[]" id="itemId" aria-label="itemId">
                    <option value="" disabled selected>{{ __('Select...') }}</option>
                    @foreach($items as $item) <option value="{{ $item->id }}">{{ $item->item_name }}</option>@endforeach
                </select>
            </th>
            <th>
                <input type="text" name="item_code[]" id="itemCode" class="form-control item_code" aria-label="itemCode" readonly>
            </th>
            <th>
                <input type="number" step="any" min="0" max="5" name="tax_id[]" id="taxId" class="form-control tax_id" aria-label="taxId" readonly>
            </th>
            <th>
                <input type="number" step="any" min="0" max="15" name="price[]" id="priceItem" class="form-control price" aria-label="priceItem" readonly>
            </th>
            <th>
                <select class="form-select item-select" name="unit_id[]" aria-label="unitID" required>
                    <option value="" disabled selected>{{ __("Select...") }}</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->unitname }}</option>
                    @endforeach
                </select>
            </th>
            <th>
                <input type="number" step="any" min="0" max="15" name="qty[]" id="qtyItem" class="form-control qty" aria-label="qtyItem">
            </th>
            <th>
                <input type="number" step="any" min="0" max="5" value="0" name="discount[]" id="discountItem" class="form-control discount" aria-label="discountItem">
            </th>
            <th>
                <input type="text" class="form-control subtotal" name="subtotal[]" disabled>
            </th>
            <th>
                <input type="text" class="form-control subtotalvat" name="subtotalvat[]" disabled>
            </th>
            <th>
                <input type="text" class="form-control subtotalbrut" name="subtotalbrut[]" disabled>
            </th>
        </tr>
    </tbody>
</table>