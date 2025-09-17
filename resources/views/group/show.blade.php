@extends('layouts.app')

@section('title', __('Group | View'))

@section('content')

@if(auth()->user()->isUser(App\Models\Group::class))

<div class="shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Group') }} | {{ __('Show') }}</b><a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Back')}}"></a></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="groupName">{{ __('Name') }}</label>
                <input type="text" name="group_name" value="{{ $groups->group_name }}" id="groupName" class="form-control" aria-label="groupName" disabled>
            </div>

        </div>
    </div>
            <a href="{{ route('group.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop