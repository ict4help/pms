@extends('layouts.app')

@section('title', __('ContractType | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\ContractType::class))

<x-blade-header title="ContractType" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('contracttype.update', $contracttypes->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="ctypeName">{{ __('Contract Type Name') }}</label>
                <input type="text" name="name" maxlength="45" value="{{ $contracttypes->name }}" id="ctypeName" class="form-control" aria-label="ctypeName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="ctypeStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="ctypeStatus" aria-label="ctypeStatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $contracttypes->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('contracttype.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop