@extends('layouts.app')

@section('content')

<?php use App\Models\Item;?>

@if(Item::isAdmin())

<title>{{ __('Item') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Item') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('item.update', $items->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="itemName">{{ __('Item Name') }}</label>
                <input type="text" name="item_name" value="{{ $items->item_name }}" id="itemName" class="form-control" aria-label="itemName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="itemCode">{{ __('Item Code') }}</label>
                <input type="text" name="item_code" value="{{ $items->item_code }}" id="itemCode" class="form-control" aria-label="itemCode" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxId">{{ __('Tax') }}</label>
                <select class="form-select" name="tax_id" id="taxId" aria-label="taxId" required="true">
                    <option value="{{ $items->tax_id }}" selected>{{ $items->tax_id }}</option>
                    @foreach($taxes as $tax) <option value="{{ $tax->taxrate }}">{{ $tax->taxrate }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="priceItem">{{ __('Price') }}</label>
                <input type="text" name="price" value="{{ $items->price }}" id="priceItem" class="form-control" aria-label="priceItem" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="unitID">{{ __('Unit') }}</label>
                <select class="form-select" name="unit_id" id="unitID" aria-label="unitID" required="true">
                    <option value="{!! $items->itemUnit['id'] ?? ''!!}" selected>{!! $items->itemUnit['unitname'] ?? ''!!}</option>
                    @foreach($units as $unit) <option value="{{ $unit->id }}">{{ $unit->unitname }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="groupId">{{ __('Group') }}</label>
                <select class="form-select" name="group_id" id="groupId" aria-label="groupId" required="true">
                    <option value="{{ $items->group_id }}" selected>{!! $items->itemGroup['group_name'] ?? ''!!}</option>
                    @foreach($groups as $group) <option value="{{ $group->id }}">{{ $group->group_name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="locationId">{{ __('Location') }}</label>
                <select class="form-select" name="location_id" id="locationId" aria-label="locationId" required="true">
                    <option value="{{ $items->location_id }}" selected>{!! $items->itemLocation['itemlocation_name'] ?? ''!!}</option>
                    @foreach($itemlocations as $itemlocation) <option value="{{ $itemlocation->id }}">{{ $itemlocation->itemlocation_name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="statusItem">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusItem" aria-label="statusItem" required="true">
                    <option value="{{ $items->status }}" selected>{{ $items->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="itemDescription">{{ __('Description / 255 char.') }}</label>
                <textarea type="textarea" name="item_description" id="itemDescription" class="form-control" aria-label="itemDescription" placeholder="" rows="10">{{ $items->item_description }}</textarea>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop