@extends('layouts.app')

@section('title', __('Team | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Team::class))

<x-blade-header title="Team" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('team.update', $teams->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-team"> -->

            <div class="col-sm-12 mb-2">
                <label class="input-team mb-1" for="teamName">{{ __('Name') }}</label>
                <input type="text" name="name" maxlength="45" value="{{ $teams->name }}" id="teamName" class="form-control" aria-label="teamName">
            </div>

            <div class="col-sm-12 mb-2">
                <input type="text" hidden value="{{Auth::user()->id}}" name="updated_by" id="updatedBy" class="form-control" aria-label="updatedBy">
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('team.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop