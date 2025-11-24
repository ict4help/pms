@extends('layouts.app')

@section('title', __('Item | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Item::class))

<x-blade-header title="Item" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('item.update', $items->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="itemName">{{ __('Item Name') }}</label>
                <input type="text" name="item_name" maxlength="45" value="{{ $items->item_name }}" id="itemName" class="form-control" aria-label="itemName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="itemCode">{{ __('Item Code') }}</label>
                <input type="text" name="item_code" maxlength="15" value="{{ $items->item_code }}" id="itemCode" class="form-control" aria-label="itemCode" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxId">{{ __('Tax') }}</label>
                <select class="form-select" name="tax_id" id="taxId" aria-label="taxId" required>
                    <option value="{{ $items->tax_id }}" selected>{{ $items->tax_id }}</option>
                    @foreach($taxes as $tax) <option value="{{ $tax->taxrate }}">{{ $tax->taxrate }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="priceItem">{{ __('Price') }}</label>
                <input type="number" step="any" name="price" value="{{ $items->price }}" id="priceItem" class="form-control" aria-label="priceItem" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="unitID">{{ __('Unit') }}</label>
                <select class="form-select" name="unit_id" id="unitID" aria-label="unitID" required>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}"
                            @if($unit->id == $items->unit_id) selected @endif>
                            {{ $unit->unitname }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="groupId">{{ __('Group') }}</label>
                <select class="form-select" name="group_id" id="groupId" aria-label="groupId" required>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}"
                            @if($group->id == $items->group_id) selected @endif>
                            {{ $group->group_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="locationId">{{ __('Location') }}</label>
                <select class="form-select" name="location_id" id="locationId" aria-label="locationId" required>
                    @foreach($itemlocations as $itemlocation)
                        <option value="{{ $itemlocation->id }}"
                            @if($itemlocation->id == $items->location_id) selected @endif>
                            {{ $itemlocation->itemlocation_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="statusItem">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusItem" aria-label="statusItem" required>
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
                <textarea type="textarea" name="item_description" id="itemDescription" class="form-control" aria-label="itemDescription" placeholder="" required rows="10">{{ $items->item_description }}</textarea>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>
    
    @include('item.group_modal')

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop