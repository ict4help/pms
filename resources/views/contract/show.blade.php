@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('Contract | View'))

@section('content')

@if(auth()->user()->isUser(App\Models\Contract::class))

<x-blade-header title="Contract" />
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="customercontract">{{ __('Customer') }}</label>
                <select class="form-select" name="customer_id" id="customercontract" aria-label="customercontract" disabled>
                    <option value="{{ $contract->customer_id }}" selected>{!! $contract->customerName['name'] ?? ''!!}</option>
                    @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="subjectcontract">{{ __('Subject') }}</label>
                <input type="text" name="subject" value="{{ $contract->subject }}" id="subjectcontract" class="form-control" aria-label="subjectcontract" placeholder="" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="valuecontract">{{ __('Contract Value') }}</label>
                <input type="text" name="cvalue" value="{{ $contract->cvalue }}" id="valuecontract" class="form-control" aria-label="valuecontract" placeholder="" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="ctypecontract">{{ __('Contract Type') }}</label>
                <select class="form-select" name="ctype" id="ctypecontract" aria-label="ctypecontract" disabled>
                    <option value="{{ $contract->ctype }}" selected>{!! $contract->contractTypeName['name'] ?? ''!!}</option>
                    @foreach($ctypes as $ctype) <option value="{{ $ctype->id }}">{{ $ctype->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" value="{{ Carbon::parse($contract->start_date)->format('Y-m-d')}}" id="startDate" class="form-control" aria-label="startDate" placeholder="" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" value="{{ Carbon::parse($contract->end_date)->format('Y-m-d')}}" id="endDate" class="form-control" aria-label="endDate" placeholder="" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taskStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="contracttatus" aria-label="contracttatus" disabled>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $contract->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="descriptioncontract">{{ __('Description') }}</label>
                <textarea type="textarea" name="description" id="descriptioncontract" class="form-control" aria-label="descriptioncontract" placeholder="" rows="10" disabled>{{ $contract->description }}</textarea>
            </div>

        </div>
    </div>
            <a href="{{ route('contract.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop