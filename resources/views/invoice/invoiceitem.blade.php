<table id="invoiceInvoiceItem" class="display" style="width:100%">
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
        </tr>
    </thead>
    <tbody>
    @if (count($invoiceitems) > 0)
        @foreach ($invoiceitems as $invoiceitem)
            <tr>
                <th>
                    <form method="POST" action="{{ route('invoiceitem.destroy',[$invoiceitem->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                    @csrf
                    @method ('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}">{{ $invoiceitem->id }}</div></img></button>
                    </form>
                </th>
                <th>
                    <input type="text" name="item_id" value="{!! $invoiceitem->invoiceItemID['item_name'] ?? ''!!}" id="itemId" class="form-control item_id" aria-label="itemId" disabled>
                </th>
                <th>
                    <input type="text" name="item_code" value="{{$invoiceitem->item_code}}" id="itemCode" class="form-control item_code" aria-label="itemCode" disabled>
                </th>
                <th>
                    <input type="text" name="tax_id" value="{{$invoiceitem->tax_id}}" id="taxId" class="form-control tax_id" aria-label="taxId" disabled>
                </th>
                <th>
                    <input type="text" name="price" value="{{$invoiceitem->price}}" id="priceItem" class="form-control price" aria-label="priceItem" disabled>
                </th>
                <th>
                    <input type="text" name="unit_id" value="{!! $invoiceitem->invoiceItemUnitID['unitname'] ?? ''!!}" id="unitItem" class="form-control unit" aria-label="unitItem" disabled>
                </th>
                <th>
                    <input type="text" name="qty" value="{{$invoiceitem->qty}}" id="qtyItem" class="form-control qty" aria-label="qtyItem" disabled>
                </th>
                <th>
                    <input type="text" name="discount" value="{{$invoiceitem->discount}}" id="discountItem" class="form-control discount" aria-label="discountItem" disabled>
                </th>
            </tr>
        @endforeach
    @else
    @endif
    </tbody>
</table>