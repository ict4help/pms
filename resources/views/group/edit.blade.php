@extends('layouts.app')

@section('title', __('Group | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Group::class))

<div class="shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Group') }} | {{ __('Edit') }}</b><a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Back')}}"></a></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('group.update', $groups->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="groupName">{{ __('Name') }}</label>
                <input type="text" name="group_name" value="{{ $groups->group_name }}" id="groupName" class="form-control" aria-label="groupName">
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusGroup">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusGroup" aria-label="statusGroup" required="true">
                    <option value="{{ $groups->status }}" selected>{{ $groups->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('group.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop