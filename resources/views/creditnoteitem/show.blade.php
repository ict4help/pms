@extends('layouts.app')

@section('title', __('CreditNoteItem | View'))

@section('content')

@if(auth()->user()->isUser(App\Models\CreditNoteItem::class))

<x-blade-header title="CreditNoteItem" />
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="CreditnoteNumber">{{ __('CreditNote No.') }}</label>
                <input type="text" name="creditnote_number" value="{!! $creditnoteitem->creditnoteItemCreditNoteID['creditnote_number'] ?? ''!!}" id="CreditnoteNumber" class="form-control" aria-label="CreditnoteNumber" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="itemName">{{ __('Item') }}</label>
                <input type="text" name="item" value="{!! $creditnoteitem->creditnoteItemItemsID['item_name'] ?? ''!!}" id="itemName" class="form-control" aria-label="itemName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="itemCode">{{ __('Item Code') }}</label>
                <input type="text" name="item_code" value="{!! $creditnoteitem->creditnoteItemItemsID['item_code'] ?? ''!!}" id="itemCode" class="form-control" aria-label="itemCode" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxId">{{ __('Item Tax') }}</label>
                <input type="text" name="item_code" value="{{ $creditnoteitem->tax_id }}" id="taxId" class="form-control" aria-label="taxId" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="priceItem">{{ __('Price') }}</label>
                <input type="text" name="price" value="{{ $creditnoteitem->price }}" id="priceItem" class="form-control" aria-label="priceItem" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="unitItem">{{ __('Unit') }}</label>
                <input type="text" name="unit" value="{!! $creditnoteitem->creditnoteItemUnitID['unitname'] ?? ''!!}" id="unitItem" class="form-control" aria-label="unitItem" disabled>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="qtyItem">{{ __('QTY') }}</label>
                <input type="text" name="qty" value="{{ $creditnoteitem->qty }}" id="qtyItem" class="form-control" aria-label="qtyItem" disabled>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="discountItem">{{ __('Discount') }}</label>
                <input type="text" name="discount" value="{{ $creditnoteitem->discount }}" id="discountItem" class="form-control" aria-label="discountItem" disabled>
            </div>

        </div>
    </div>

            <a href="{{ route('creditnoteitem.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop