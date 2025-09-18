@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('ToDo | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\ToDo::class))

<x-blade-header title="ToDo" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('todo.update', $todo->id) }}">
        @csrf
        @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-md-12 mb-4">
                <label class="input-group mb-1" for="titleToDo">{{ __('Title') }}</label>
                <input type="text" name="title" value="{{$todo->title}}" id="titleToDo" class="form-control" aria-label="titleToDo" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="dueDate">{{ __('Due Date') }}</label>
                <input type="date" name="duedate" value="{{ $todo->duedate }}" id="dueDate" class="form-control" aria-label="dueDate" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="todoStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="todoStatus" aria-label="todoStatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $todo->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <input type="hidden" name="updated_by" id="updatedBy" value="{{Auth::user()->id}}" class="form-control" aria-label="updatedBy" required="true" placeholder="">
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-4">
                <label class="input-group mb-1" for="descriptionToDo">{{ __('Description') }}</label>
                <textarea type="textarea" name="description" id="descriptionToDo" class="form-control" aria-label="descriptionToDo" rows="3" required>{{$todo->description}}</textarea>
            </div>
        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('todo.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop