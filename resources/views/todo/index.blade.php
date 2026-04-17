@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('ToDo | Create'))

@section('content')

@if(Auth::user()->canRead())

<div class="shadow p-3 text-start">

    <div class="fs-4"><b>{{ __('ToDo')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('todo.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>
    @include('todo.index_top')

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($todos) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Overdue') }}</th>
                    <th>{{ __('Title') }}</th>
                    <th>{{ __('Due Date') }}</th>                    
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
                            <td>{{ $todo->id }}</td>
                            @if($todo->status == 'Inactive')
                                <td>
                                    <form enctype="multipart/form-data" id="todoForm_{{ $todo->id }}" action="{{ route('todo.changeToDoStatus', $todo->id) }}" method="POST" style="display: inline;">
                                        @csrf

                                    <select class="form-select bg-secondary" name="status" id="todoStatus_{{ $todo->id }}" aria-label="todoStatus" required>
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
                            @else
                                <td>
                                    <form enctype="multipart/form-data" id="todoForm_{{ $todo->id }}" action="{{ route('todo.changeToDoStatus', $todo->id) }}" method="POST" style="display: inline;">
                                        @csrf

                                    <select class="form-select" name="status" id="todoStatus_{{ $todo->id }}" aria-label="todoStatus" required>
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
                            @endif
                            <?php
                            $todoenddate = Carbon::parse($todo->duedate)->format('Y-m-d');
                            $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($todoenddate);
                            ?>
                            @if ($overdue < 0)
                                @if ($todo->status == 'Active')
                                <td>{{ $overdue }} days <i class="bi bi-bell text-danger"></i></td>
                                @else
                                <td>N/A</td>
                                @endif
                            @else
                            <td>{{ $overdue }} days <i class="bi bi-bell text-success"></i></td>
                            @endif
                            <td>{{ $todo->title }}</td>
                            <td>{{ $todo->duedate }}</td>                            
                            <td>{!! str_limit($todo->description, 35) !!}</td>
                            <td>{!! $todo->todoUserName['name'] ?? ''!!}</td>
                            <td>{!! $todo->todoUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('todo.show',[$todo->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('todo.edit',[$todo->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('todo.destroy',[$todo->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                    <a href="{{ route('todo.cloneToDo',[$todo->id]) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Clone" onclick="return confirm('{{__('Clone Confirm')}}');"><i class="bi bi-copy"></i></a>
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