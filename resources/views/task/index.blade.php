@extends('layouts.app')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<?php use App\Models\Task;?>

@if(Task::isUser())

<title>{{ __('Task | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Task')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('task.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>
    @include('task.index_top')

    <div class="p-3">
        <table id="exampleTask" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($tasks) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Subject') }}</th>
                    <th>{{ __('Start Date') }}</th>
                    <th>{{ __('End Date') }}</th>
                    <th>{{ __('Overdue') }}</th>
                    <th>{{ __('Priority') }}</th>
                    <th>{{ __('Related App') }}</th>
                    <th>{{ __('Assigned To') }}</th>
                    <th>{{ __('Activity') }}</th>
                    <th>{{ __('Status') }}</th>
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
                            <td>{{ $task->subject }}</td>
                            <td>{{ $task->start_date }}</td>
                            <td>{{ $task->end_date }}</td>
                            <?php
                            $taskduedate = Carbon::parse($task->end_date)->format('Y-m-d');
                            $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($taskduedate);
                            ?>
                            @if ($task->activity == 'In Progress' AND $task->status == 'Active' AND $overdue < 0)
                            <td>{{ $overdue }} days <i class="bi bi-bell text-danger"></i></td>
                            @else
                            <td>N/A <i class="bi bi-bell text-success"></i></td>
                            @endif
                            <td>{{ $task->priority }}</td>
                            <td>{!! $task->taskAppName['name'] ?? ''!!}</td>
                            <td>{!! $task->taskAssigned['name'] ?? ''!!}</td>
                            <td>{{ $task->activity }}</td>
                            <td>
                                <form enctype="multipart/form-data" class="row col-12" id="{{ $task->id }}" method="POST" action="{{ route('task.changeTaskStatus', $task->id) }}">
                                @csrf
                                    <div class="col-10">
                                        <select class="form-select d-inline" name="status" id="taskStatus" aria-label="taskStatus" required="true">
                                            <option {{ ($task->status == 'Active') ? 'selected' : '' }} value="{{ __('Active') }}" onclick="document.getElementById('{{ $task->id }}').submit();">{{ __('Active') }}</option>
                                            <option {{ ($task->status == 'Inactive') ? 'selected' : '' }} value="{{ __('Inactive') }}" onclick="document.getElementById('{{ $task->id }}').submit();">{{ __('Inactive') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-2">
                                            <button type="submit" class="bi bi-check2-circle" style="height: 30px; width: 30px" onclick="document.getElementById('{{ $task->id }}').submit();"></button>
                                    </div>
                                </form>
                            </td>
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
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')

<script type="text/javascript" >

    $('#exampleTask').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '15%', targets: 0 }, { width: '12%', targets: 8 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop