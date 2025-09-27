@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('Task'))

@section('content')

@if(auth()->user()->isUser(App\Models\Task::class))

<div class="shadow p-3 text-start">

    <div class="fs-4"><b>{{ __('Task')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('task.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>
    @include('task.index_top')

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($tasks) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Overdue') }}</th>                    
                    <th>{{ __('Start Date') }}</th>
                    <th>{{ __('End Date') }}</th>
                    <th>{{ __('Subject') }}</th>                    
                    <th>{{ __('Priority') }}</th>
                    <th>{{ __('Related App') }}</th>
                    <th>{{ __('Assigned To') }}</th>
                    <th>{{ __('Activity') }}</th>                    
                    <th>{{ __('Note') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated by') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($tasks) > 0)
                    @foreach ($tasks as $task)
                    
                        <tr data-entry-id="{{ $task->id }}">
                            <td>{{ $task->id }}</td>
                            <td>
                                <form enctype="multipart/form-data" id="taskForm_{{ $task->id }}" action="{{ route('task.changeTaskStatus', $task->id) }}" method="POST" style="display: inline;">
                                    @csrf

                                    <select class="form-select" name="status" id="taskStatus_{{ $task->id }}" aria-label="taskStatus" required="true">
                                        <option {{ ($task->status == 'Active') ? 'selected' : '' }} value="{{ __('Active') }}">{{ __('Active') }}</option>
                                        <option {{ ($task->status == 'Inactive') ? 'selected' : '' }} value="{{ __('Inactive') }}">{{ __('Inactive') }}</option>
                                    </select>

                                    <input type="hidden" name="task_id" value="{{ $task->id }}">
                                    <button type="submit" id="submitBtn_{{ $task->id }}" hidden></button>

                                </form>
                                <script>
                                    document.getElementById("taskStatus_{{ $task->id }}").addEventListener("change", function() {
                                        document.getElementById("submitBtn_{{ $task->id }}").click();
                                    });
                                </script>
                            </td>
                            <?php
                            $taskduedate = Carbon::parse($task->end_date)->format('Y-m-d');
                            $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($taskduedate);
                            ?>
                            @if ($task->activity == 'In Progress' AND $task->status == 'Active' AND $overdue < 0)
                            <td>{{ $overdue }} days <i class="bi bi-bell text-danger"></i></td>
                            @else
                            <td>N/A <i class="bi bi-bell text-success"></i></td>
                            @endif                            
                            <td>{{ $task->start_date }}</td>
                            <td>{{ $task->end_date }}</td>
                            <td>{{ $task->subject }}</td>                                                      
                            <td>{{ $task->priority }}</td>
                            <td>{!! $task->taskAppName['name'] ?? ''!!}</td>
                            <td>{!! $task->taskAssigned['name'] ?? ''!!}</td>
                            <td>{{ $task->activity }}</td>                            
                            <td>{!! str_limit($task->note, 25) !!}</td>
                            <td>{!! $task->taskUserName['name'] ?? ''!!}</td>
                            <td>{!! $task->taskUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('task.show',[$task->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('task.edit',[$task->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('task.destroy',[$task->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                </div>
                            </td>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop