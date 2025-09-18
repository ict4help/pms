@extends('layouts.app')

@section('title', __('Tax | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Tax::class))

<x-blade-header title="Tax" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('tax.update', $tax->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxName">{{ __('Tax Name') }}</label>
                <input type="text" name="taxname" value="{{ $tax->taxname }}" id="taxName" class="form-control" aria-label="taxName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxRate">{{ __('Tax Rate') }}</label>
                <input type="number" name="taxrate" step="any" min="00.00" value="{{ $tax->taxrate }}" id="taxRate" class="form-control" aria-label="taxRate" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taxStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="taxStatus" aria-label="taxStatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $tax->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('tax.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop