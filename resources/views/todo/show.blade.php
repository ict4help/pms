@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('ToDo | Create'))

@section('content')

@if(auth()->user()->isUser(App\Models\ToDo::class))

<x-blade-header title="ToDo" />
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-md-12 mb-4">
                <label class="input-group mb-1" for="titleToDo">{{ __('Title') }}</label>
                <input type="text" name="title" value="{{ $todo->title }}" id="titleToDo" class="form-control" aria-label="titleToDo" disabled>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="dueDate">{{ __('Due Date') }}</label>
                <input type="date" name="duedate" value="{{ $todo->duedate }}" id="dueDate" class="form-control" aria-label="dueDate" disabled>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="taskStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="todotatus" aria-label="todotatus" disabled>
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
        </div>

        <div class="row">
            <div class="col-md-12 mb-4">
                <label class="input-group mb-1" for="descriptionToDo">{{ __('Description') }}</label>
                <textarea type="textarea" name="description" id="descriptionToDo" class="form-control" aria-label="descriptionToDo" rows="3" disabled>{{ $todo->description }}</textarea>
            </div>
        </div>
    </div>
            <a href="{{ route('todo.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop