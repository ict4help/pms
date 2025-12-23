@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('Contract | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Contract::class))

<x-blade-header title="Contract" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('contract.update', $contract->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="customerContracts">{{ __('Customer') }}</label>
                <select class="form-select" name="customer_id" id="customerContracts" aria-label="customerContracts" required>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            @if($customer->id == $contract->customerName['name']) selected @endif>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="subjectContracts">{{ __('Subject') }}</label>
                <input type="text" name="subject" maxlength="45" value="{{ $contract->subject }}" id="subjectContracts" class="form-control" aria-label="subjectContracts" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="valueContracts">{{ __('Contract Value') }}</label>
                <input type="text" name="cvalue" maxlength="11" value="{{ $contract->cvalue }}" id="valueContracts" class="form-control" aria-label="valueContracts" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="ctypeContracts">{{ __('Contract Type') }}</label>
                <select class="form-select" name="ctype" id="ctypeContracts" aria-label="ctypeContracts" required>
                    @foreach($ctypes as $ctype)
                        <option value="{{ $ctype->id }}"
                            @if($ctype->id == $contract->contractTypeName['name']) selected @endif>
                            {{ $ctype->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" value="{{ Carbon::parse($contract->start_date)->format('Y-m-d')}}" id="startDate" class="form-control" aria-label="startDate" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" value="{{ Carbon::parse($contract->end_date)->format('Y-m-d')}}" id="endDate" class="form-control" aria-label="endDate" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="contractStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="contractStatus" aria-label="contractStatus" required>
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
                <label class="input-group mb-1" for="descriptionContracts">{{ __('Description') }}</label>
                <textarea type="textarea" name="description" id="descriptionContracts" class="form-control" aria-label="descriptionContracts" placeholder="" rows="10" required>{{ $contract->description }}</textarea>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('contract.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop