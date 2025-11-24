@extends('layouts.app')

@section('title', __('Item | View'))

@section('content')

@if(auth()->user()->isUser(App\Models\Item::class))

<x-blade-header title="Item" />
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="itemName">{{ __('Item Name') }}</label>
                <input type="text" name="item_name" maxlength="45" value="{{ $items->item_name }}" id="itemName" class="form-control" aria-label="itemName" disabled>
            </div>

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="itemCode">{{ __('Item Code') }}</label>
                <input type="text" name="item_code" maxlength="11" value="{{ $items->item_code }}" id="itemCode" class="form-control" aria-label="itemCode" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxId">{{ __('Tax') }}</label>
                <select class="form-select" name="tax_id" id="taxId" aria-label="taxId" disabled>
                    <option value="{{ $items->tax_id }}" selected>{{ $items->tax_id }}</option>
                    @foreach($taxes as $tax) <option value="{{ $tax->taxrate }}">{{ $tax->taxrate }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="priceItem">{{ __('Price') }}</label>
                <input type="number" name="price" value="{{ $items->price }}" id="priceItem" class="form-control" aria-label="priceItem" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="unitItem">{{ __('Unit') }}</label>
                <select class="form-select" name="unit_id" id="unitItem" aria-label="unitItem" disabled>
                    <option value="{{ $items->id }}" selected>{!! $items->itemUnit['unitname'] ?? ''!!}</option>
                    @foreach($units as $unit) <option value="{{ $unit->id }}">{{ $unit->unitname }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="groupId">{{ __('Group') }}</label>
                <select class="form-select" name="group_id" id="groupId" aria-label="groupId" disabled>
                    <option value="{{ $items->group_id }}" selected>{!! $items->itemGroup['group_name'] ?? ''!!}</option>
                    @foreach($groups as $group) <option value="{{ $group->id }}">{{ $group->group_name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="locationId">{{ __('Location') }}</label>
                <select class="form-select" name="location_id" id="locationId" aria-label="locationId" disabled>
                    <option value="{{ $items->location_id }}" selected>{!! $items->itemLocation['itemlocation_name'] ?? ''!!}</option>
                    @foreach($itemlocations as $itemlocation) <option value="{{ $itemlocation->id }}">{{ $itemlocation->itemlocation_name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="statusItem">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusItem" aria-label="statusItem" disabled>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $items->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="itemDescription">{{ __('Description / 255 char.') }}</label>
                <textarea type="textarea" name="item_description" id="itemDescription" class="form-control" aria-label="itemDescription" disabled rows="10">{{ $items->item_description }}</textarea>
            </div>

        </div>
    </div>

            <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop