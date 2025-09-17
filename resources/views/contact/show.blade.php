@extends('layouts.app')

@section('title', __('Contact | View'))

@section('content')

@if(auth()->user()->isUser(App\Models\Contact::class))

<title>{{ __('Contact') }}</title>

<div class="shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Contact') }} | {{ __('Show') }}</b></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="customerId">{{ __('customer') }}</label>
                    <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" disabled>
                    <option value="{{ $contacts->customer_id }}" selected>{!! $contacts->customerName['name'] ?? ''!!}</option>
                    @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="titleName">{{ __('Title') }}</label>
                <select class="form-select" name="title" id="titleName" aria-label="titleName" disabled>
                    <option value="{{ $contacts->title }}" selected>{{ $contacts->title }}</option>
                    <option value="Mr.">{{ __('Mr.') }}</option>
                    <option value="Mrs.">{{ __('Mrs.') }}</option>
                    <option value="Ms.">{{ __('Ms.') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="firstName">{{ __('First Name') }}</label>
                <input type="text" name="firstname" value="{{ $contacts->firstname }}" id="firstName" class="form-control" aria-label="firstName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="lastName">{{ __('Last Name') }}</label>
                <input type="text" name="lastname" value="{{ $contacts->lastname }}" id="lastName" class="form-control" aria-label="lastName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="emailAdress">{{ __('Email') }}</label>
                <input type="text" name="email" value="{{ $contacts->email }}" id="emailAdress" class="form-control" aria-label="emailAdress" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneNumber">{{ __('Phone Number') }}</label>
                <input type="text" name="phonenumber" value="{{ $contacts->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="appStatus" aria-label="appStatus" disabled>
                    <option value="{{ $contacts->status }}" selected>{{ $contacts->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>
            <a href="{{ route('contact.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop