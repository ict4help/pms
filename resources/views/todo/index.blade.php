@extends('layouts.app')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<?php use App\Models\ToDo;?>

@if(ToDo::isUser())

<title>{{ __('ToDo | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('ToDo')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('todo.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE ToDo') }}</b></a></button></div><hr>
    @include('todo.index_top')

    <div class="p-3">
        <table id="exampleToDo" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($todos) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('Title') }}</th>
                    <th>{{ __('Due Date') }}</th>
                    <th>{{ __('Overdue') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Description') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated by') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($todos) > 0)
                    @foreach ($todos as $todo)
                    
                        <tr data-entry-id="{{ $todo->id }}">
                            <td>{{ $todo->title }}</td>
                            <td>{{ $todo->duedate }}</td>
                            <?php
                            $todoenddate = Carbon::parse($todo->duedate)->format('Y-m-d');
                            $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($todoenddate);
                            ?>
                            @if ($overdue < 0)
                            <td>{{ $overdue }} days <i class="bi bi-bell text-danger"></i></td>
                            @else
                            <td>{{ $overdue }} days <i class="bi bi-bell text-success"></i></td>
                            @endif
                            <!-- <td>{{ $todo->status }}</td> -->
                            <td><!-- This does not work in Chrome -->
                                <!-- <form enctype="multipart/form-data" class="row col-12" id="{{ $todo->id }}" method="POST" action="{{ route('todo.changeToDoStatus', $todo->id) }}">
                                @csrf
                                    <div class="col-10">
                                        <select class="form-select d-inline" name="status" id="todoStatus" aria-label="todoStatus" required="true">
                                            <option {{ ($todo->status == 'Active') ? 'selected' : '' }} value="{{ __('Active') }}" onclick="document.getElementById('{{ $todo->id }}').submit();">{{ __('Active') }}</option>
                                            <option {{ ($todo->status == 'Inactive') ? 'selected' : '' }} value="{{ __('Inactive') }}" onclick="document.getElementById('{{ $todo->id }}').submit();">{{ __('Inactive') }}</option>
                                        </select>
                                    </div>
                                    <div class="col-2">
                                            <button type="submit" class="bi bi-check2-circle" style="height: 30px; width: 30px" onclick="document.getElementById('{{ $todo->id }}').submit();"></button>
                                    </div>
                                </form> -->
                                <form enctype="multipart/form-data" class="row col-12" id="todoForm_{{ $todo->id }}" action="{{ route('todo.changeToDoStatus', $todo->id) }}" method="POST">
                                    @csrf

                                <select class="form-select d-inline" name="status" id="todoStatus_{{ $todo->id }}" aria-label="todoStatus" required="true">
                                    <option {{ ($todo->status == 'Active') ? 'selected' : '' }} value="{{ __('Active') }}">{{ __('Active') }}</option>
                                    <option {{ ($todo->status == 'Inactive') ? 'selected' : '' }} value="{{ __('Inactive') }}">{{ __('Inactive') }}</option>
                                </select>                                
                                    <input type="hidden" name="todo_id" value="{{ $todo->id }}">
                                    <button type="submit" id="submitBtn_{{ $todo->id }}" hidden></button>
                                </form>

                                <script>
                                    document.getElementById("todoStatus_{{ $todo->id }}").addEventListener("change", function() {
                                        document.getElementById("submitBtn_{{ $todo->id }}").click();
                                    });
                                </script>

                            </td>
                            <td>{{ $todo->description }}</td>
                            <td>{!! $todo->todoUserName['name'] ?? ''!!}</td>
                            <td>{!! $todo->todoUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('todo.show',[$todo->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('todo.edit',[$todo->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('todo.destroy',[$todo->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}"></div></img></button>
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

    $('#exampleToDo').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    //columnDefs: [{ width: '15%', targets: 3 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop