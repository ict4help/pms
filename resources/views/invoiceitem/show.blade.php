@extends('layouts.app')

@section('content')

<?php use App\Models\InvoiceItem;?>

@if(InvoiceItem::isAdmin())

<title>{{ __('InvoiceItem') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('InvoiceItem') }} | {{ __('View') }}</b></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="invoiceNumber">{{ __('Invoice No.') }}</label>
                <input type="text" name="invoice_number" value="{!! $invoiceitems->invoiceItemInvoice['invoice_number'] ?? ''!!}" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="itemName">{{ __('Item') }}</label>
                <input type="text" name="item" value="{!! $invoiceitems->invoiceItem['item_name'] ?? ''!!}" id="itemName" class="form-control" aria-label="itemName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="itemCode">{{ __('Item Code') }}</label>
                <input type="text" name="item_code" value="{!! $invoiceitems->invoiceItem['item_code'] ?? ''!!}" id="itemCode" class="form-control" aria-label="itemCode" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxId">{{ __('Item Code') }}</label>
                <input type="text" name="item_code" value="{{ $invoiceitems->tax_id }}" id="taxId" class="form-control" aria-label="taxId" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="priceItem">{{ __('Price') }}</label>
                <input type="text" name="price" value="{{ $invoiceitems->price }}" id="priceItem" class="form-control" aria-label="priceItem" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="unitItem">{{ __('Unit') }}</label>
                <input type="text" name="unit" value="{{ $invoiceitems->unit }}" id="unitItem" class="form-control" aria-label="unitItem" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="qtyItem">{{ __('QTY') }}</label>
                <input type="text" name="qty" value="{{ $invoiceitems->qty }}" id="qtyItem" class="form-control" aria-label="qtyItem" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="discountItem">{{ __('Discount') }}</label>
                <input type="text" name="discount" value="{{ $invoiceitems->discount }}" id="discountItem" class="form-control" aria-label="discountItem" disabled>
            </div>

        </div>
    </div>

            <a href="{{ route('invoiceitem.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop