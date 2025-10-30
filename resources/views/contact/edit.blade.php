@extends('layouts.app')

@section('title', __('Contact | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Contact::class))

<x-blade-header title="Contact" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('contact.update', $contact->id) }}">
        @csrf
        @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="customerId">{{ __('Customer') }}</label>
                <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" required>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            @if($customer->id == $contact->customerName['name']) selected @endif>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="titleName">{{ __('Title') }}</label>
                <select class="form-select" name="title" id="titleName" aria-label="titleName" required>
                    <option value="{{ $contact->title }}" selected>{{ $contact->title }}</option>
                    <option value="Mr.">{{ __('Mr.') }}</option>
                    <option value="Mrs.">{{ __('Mrs.') }}</option>
                    <option value="Ms.">{{ __('Ms.') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="contactName">{{ __('Name') }}</label>
                <input type="text" name="name" maxlength="45" value="{{ $contact->name }}" id="contactName" class="form-control" aria-label="contactName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="emailAdress">{{ __('Email') }}</label>
                <input type="text" name="email" maxlength="45" value="{{ $contact->email }}" id="emailAdress" class="form-control" aria-label="emailAdress" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneNumber">{{ __('Phone Number') }}</label>
                <input type="text" name="phonenumber" maxlength="19" value="{{ $contact->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="contactStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="contactStatus" aria-label="contactStatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $contact->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('contact.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop