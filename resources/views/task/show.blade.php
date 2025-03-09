@extends('layouts.app')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<?php use App\Models\Task;?>

@if(Task::isUser())

<title>{{ __('Task') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Task') }} | {{ __('View') }}</b></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="subjectTask">{{ __('Subject') }}</label>
                <input type="text" name="subject" value="{{ $tasks->subject }}" id="subjectTask" class="form-control" aria-label="subjectTask" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-2">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" value="{{ Carbon::parse($tasks->start_date)->format('Y-m-d')}}" id="startDate" class="form-control" aria-label="startDate" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-2">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" value="{{ Carbon::parse($tasks->end_date)->format('Y-m-d')}}" id="endDate" class="form-control" aria-label="endDate" disabled>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="priorityTask">{{ __('Priority') }}</label>
                <select class="form-select" name="priority" id="priorityTask" aria-label="priorityTask" disabled>
                    <option value="{{ $tasks->priority }}" selected>{{ $tasks->priority }}</option>
                    <option value="Low">{{ __('Low') }}</option>
                    <option value="Medium">{{ __('Medium') }}</option>
                    <option value="High">{{ __('High') }}</option>
                    <option value="Urgent">{{ __('Urgent') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="relatedApp">{{ __('Related App') }}</label>
                <select class="form-select" name="related_app" id="relatedApp" aria-label="relatedApp" disabled>
                    <option value="{{ $tasks->related_app }}" selected>{!! $tasks->taskAppName['name'] ?? ''!!}</option>
                    @foreach($apps as $app) <option value="{{ $app->id }}">{{ $app->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="assignedTo">{{ __('Assigned To') }}</label>
                <select class="form-select" name="assigned_to" id="assignedTo" aria-label="assignedTo" disabled>
                    <option value="{{ $tasks->assigned_to }}" selected>{!! $tasks->taskUserName['name'] ?? ''!!}</option>
                    @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="activityTask">{{ __('Activity') }}</label>
                <select class="form-select" name="activity" id="activityTask" aria-label="activityTask" disabled>
                    <option  value="{{ $tasks->assigned_to }}" selected>{{ $tasks->assigned_to }}</option>
                    <option value="Not Started">{{ __('Not Started') }}</option>
                    <option value="In Progress">{{ __('In Progress') }}</option>
                    <option value="Complete">{{ __('Complete') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="taskStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="taskStatus" aria-label="taskStatus" disabled>
                    <option value="{{ $tasks->status }}" selected>{{ $tasks->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="noteTask">{{ __('Note') }}</label>
                <textarea type="textarea" name="note" id="noteTask" class="form-control" aria-label="noteTask" disabled rows="10">{{ $tasks->note }}</textarea>
            </div>

        </div>
    </div>
            <a href="{{ route('task.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop