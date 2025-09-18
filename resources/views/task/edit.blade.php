@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('Task | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Task::class))

<x-blade-header title="Task" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('task.update', $task->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="subjectTask">{{ __('Subject') }}</label>
                <input type="text" name="subject" value="{{ $task->subject }}" id="subjectTask" class="form-control" aria-label="subjectTask" placeholder="">
            </div>

            <div class="col-sm-6 col-md-3 mb-2">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" value="{{ Carbon::parse($task->start_date)->format('Y-m-d')}}" id="startDate" class="form-control" aria-label="startDate" placeholder="">
            </div>

            <div class="col-sm-6 col-md-3 mb-2">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" value="{{ Carbon::parse($task->end_date)->format('Y-m-d')}}" id="endDate" class="form-control" aria-label="endDate" placeholder="">
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="priorityTask">{{ __('Priority') }}</label>
                <select class="form-select" name="priority" id="priorityTask" aria-label="priorityTask" required>
                    @php
                        $priorities = ['Low', 'Medium', 'High', 'Urgent'];
                    @endphp
                    @foreach ($priorities as $priority)
                        <option value="{{ $priority }}" {{ $task->priority === $priority ? 'selected' : '' }}>
                            {{ $priority }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="relatedApp">{{ __('Related App') }}</label>
                <select class="form-select" name="related_app" id="relatedApp" aria-label="relatedApp" required>
                    @foreach($apps as $app)
                        <option value="{{ $app->id }}"
                            @if($app->id == $task->taskAppName['id']) selected @endif>
                            {{ $app->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4" id="relatedAppContentDiv">
                <label class="input-group mb-1" for="relatedAppContent">{{ __('Related App Content') }}</label>
                <select class="form-select" name="related_app_content" id="relatedAppContent" aria-label="relatedAppContent" required="true">
                    <option value="{{ $task->related_app_content }}">{{ $relatedAppContent }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="assignedTo">{{ __('Assigned To') }}</label>
                <select class="form-select" name="assigned_to" id="assignedTo" aria-label="assignedTo" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            @if($user->id == $task->taskAssigned['id']) selected @endif>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="activityTask">{{ __('Activity') }}</label>
                <select class="form-select" name="activity" id="activityTask" aria-label="activityTask" required>
                    @php
                        $activities = ['Not Started', 'In Progress', 'Complete'];
                    @endphp
                    @foreach ($activities as $activity)
                        <option value="{{ $activity }}" {{ $task->activity === $activity ? 'selected' : '' }}>
                            {{ $activity }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="taskStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="taskStatus" aria-label="taskStatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $task->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="noteTask">{{ __('Note') }}</label>
                <textarea type="textarea" name="note" id="noteTask" class="form-control" aria-label="noteTask" required rows="10">{{ $task->note }}</textarea>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('task.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')

<script>
    window.onload = function() {
        $("#relatedAppContentDiv").show();

        $('#relatedApp').on('change', function(e) {
            $("#relatedAppContentDiv").show();
            var related_app1 = e.target.value;

            // Ajax call
            $.get('{{url('task-dropdown')}}?related_app=' + related_app1, function(data) {

                // Clear the existing options
                $('#relatedAppContent').empty();
                $('#relatedAppContent').append('<option value="">Please choose one</option>'); // Default option

                // Loop through data and append options
                $.each(data, function(create, pathObj) {
                    //var optionText = pathObj.name || pathObj.title || pathObj.invoice_number || pathObj.invoice_item; // Use name if available, otherwise fallback to title
                    var firstColumnValue = Object.values(pathObj)[1]; // Get the value of the first property
                    //var optionText = pathObj.firstColumn || 'Fallback Value'; //firstColumn
                    $('#relatedAppContent').append('<option value="' + pathObj.id + '">' + firstColumnValue + '</option>');
                });
            });
        });
    };
</script>

@stop