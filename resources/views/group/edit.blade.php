@extends('layouts.app')

@section('title', __('ItemGroup | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\ItemGroup::class))

<x-blade-header title="ItemGroup" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('group.update', $groups->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="groupName">{{ __('Name') }}</label>
                <input type="text" name="group_name" maxlength="45" value="{{ $groups->group_name }}" id="groupName" class="form-control" aria-label="groupName" required>
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusGroup">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusGroup" aria-label="statusGroup" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $groups->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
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
    {{ __('Forbiden access') }}
    </div>
@endif
@stop