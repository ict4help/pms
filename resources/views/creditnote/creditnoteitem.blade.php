<table id="creditnoteItem" class="display" style="width:100%">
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
    @if (count($creditnoteitems) > 0)
        @foreach ($creditnoteitems as $creditnoteitem)
            <tr>
                <th>
                    <form method="POST" action="{{ route('creditnoteitem.destroy',[$creditnoteitem->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                    @csrf
                    @method ('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}">{{ $creditnoteitem->id }}</div></img></button>
                    </form>
                </th>
                <th>
                    <input type="text" name="item_id" value="{!! $creditnoteitem->creditnoteItemItemsID['item_name'] ?? ''!!}" id="itemId" class="form-control item_id" aria-label="itemId" disabled>
                </th>
                <th>
                    <input type="text" name="item_code" value="{{$creditnoteitem->item_code}}" id="itemCode" class="form-control item_code" aria-label="itemCode" disabled>
                </th>
                <th>
                    <input type="text" name="tax_id" value="{{$creditnoteitem->tax_id}}" id="taxId" class="form-control tax_id" aria-label="taxId" disabled>
                </th>
                <th>
                    <input type="text" name="price" value="{{$creditnoteitem->price}}" id="priceItem" class="form-control price" aria-label="priceItem" disabled>
                </th>
                <th>
                    <input type="text" name="unit_id" value="{!! $creditnoteitem->creditnoteItemUnitID['unitname'] ?? ''!!}" id="unitItem" class="form-control unit" aria-label="unitItem" disabled>
                </th>
                <th>
                    <input type="text" name="qty" value="{{$creditnoteitem->qty}}" id="qtyItem" class="form-control qty" aria-label="qtyItem" disabled>
                </th>
                <th>
                    <input type="text" name="discount" value="{{$creditnoteitem->discount}}" id="discountItem" class="form-control discount" aria-label="discountItem" disabled>
                </th>
            </tr>
        @endforeach
    @else
    @endif
    </tbody>
</table>