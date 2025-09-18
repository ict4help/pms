@extends('layouts.app')

@section('title', __('Team | View'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Team::class))

<x-blade-header title="Team" />
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-team"> -->

            <div class="col-sm-12 mb-2">
                <label class="input-team mb-1" for="teamName">{{ __('Name') }}</label>
                <input type="text" name="teamname" value="{{ $teams->teamname }}" id="teamName" class="form-control" aria-label="teamName" disabled>
            </div>

        </div>
    </div>
            <a href="{{ route('team.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop