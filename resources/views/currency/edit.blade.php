@extends('layouts.app')

@section('title', __('Currency | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Currency::class))

<x-blade-header title="Currency" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('currency.update', $currency->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="currencySymbol">{{ __('Currency Symbol') }}</label>
                <input type="text" name="currencysymbol" value="{{ $currency->currencysymbol }}" id="currencySymbol" class="form-control" aria-label="currencySymbol" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="currencyName">{{ __('Currency Name') }}</label>
                <input type="text" name="currencyname" value="{{ $currency->currencyname }}" id="currencyName" class="form-control" aria-label="currencyName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusCurrency">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusCurrency" aria-label="statusCurrency" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $currency->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('currency.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop