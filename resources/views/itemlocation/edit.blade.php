@extends('layouts.app')

@section('title', __('ItemLocation | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\ItemLocation::class))

<x-blade-header title="ItemLocation" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('itemlocation.update', $itemlocations->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-itemlocation"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-itemlocation mb-1" for="itemLocationName">{{ __('Name') }}</label>
                <input type="text" name="itemlocation_name" value="{{ $itemlocations->itemlocation_name }}" id="itemLocationName" class="form-control" aria-label="itemLocationName">
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-itemlocation mb-1" for="statusItemLocation">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusItemLocation" aria-label="statusItemLocation" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $itemlocations->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('itemlocation.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop