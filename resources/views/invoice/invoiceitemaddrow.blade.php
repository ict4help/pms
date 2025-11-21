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
            <td data-label="">
                <button type="button" name="remove" id="0" class="btn btn-danger btn_remove">
                    <i class="bi bi-x-square"></i>
                </button>
            </td>

            <td data-label="Item">
                <select class="form-select" name="item_id[]" aria-label="itemId" required>
                    <option value="" disabled selected>Select...</option>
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
                <input type="text" class="form-control subtotal" name="subtotal[]" disabled>
            </td>

            <td data-label="VAT">
                <input type="text" class="form-control subtotalvat" name="subtotalvat[]" disabled>
            </td>

            <td data-label="Total">
                <input type="text" class="form-control subtotalbrut" name="subtotalbrut[]" disabled>
            </td>
        </tr>
    </tbody>
</table>