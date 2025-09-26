@extends('layouts.app')

@section('title', __('Item | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Item::class))

<x-blade-header title="Item" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('item.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="itemName">{{ __('Item Name') }}</label>
                <input type="text" name="item_name" value="{{ old('item_name') }}" maxlength="45" id="itemName" class="form-control" aria-label="itemName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="itemCode">{{ __('Item Code') }}</label>
                <input type="text" name="item_code" maxlength="15" id="itemCode" class="form-control" aria-label="itemCode" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="taxId">{{ __('Tax %') }}</label>
                <select class="form-select" name="tax_id" id="taxId" aria-label="taxId" required>
                    <option value="" disabled selected>{{ __('Select...') }}</option>
                    @foreach($taxes as $tax) <option value="{{ $tax->taxrate }}">{{ $tax->taxrate }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="priceItem">{{ __('Price') }}</label>
                <input type="number" step="any" name="price" id="priceItem" class="form-control" aria-label="priceItem" placeholder="" required>
            </div>
            
            <div class="col-sm-6 col-md-4 mb-2">
                <div class="mb-2 input-group">
                    <label class="input-group mb-1" for="unitItem">{{ __('Unit') }}</label>
                    <select class="form-select" name="unit_id" id="unitItem" aria-label="unitItem" required>
                        <option value="" disabled selected>{{ __('Select...') }}</option>
                        @foreach($units as $unit) <option value="{{ $unit->id }}">{{ $unit->unitname }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#unitModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-4">
                <div class="mb-2 input-group">
                    <label class="input-group mb-1" for="groupId">{{ __('Group') }}</label>
                    <select class="form-select" name="group_id" id="groupId" aria-label="groupId" required>
                        <option value="" disabled selected>{{ __('Select an option...') }}</option>
                        @foreach($groups as $group) <option value="{{ $group->id }}">{{ $group->group_name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#groupModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <div class="mb-2 input-group">
                    <label class="input-group mb-1" for="locationId">{{ __('Location') }}</label>
                    <select class="form-select" name="location_id" id="locationId" aria-label="locationId" required>
                        <option value="" disabled selected>{{ __('Select...') }}</option>
                        @foreach($itemlocations as $itemlocation) <option value="{{ $itemlocation->id }}">{{ $itemlocation->itemlocation_name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#locationModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="statusItem">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusItem" aria-label="statusItem" required>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="itemDescription">{{ __('Description / 255 char.') }}</label>
                <textarea type="textarea" name="item_description" id="itemDescription" class="form-control" aria-label="itemDescription" placeholder="" required rows="10"></textarea>
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

    @include('item.unit_modal')
    @include('item.group_modal')
    @include('item.location_modal')

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop