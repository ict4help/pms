<table id="exampleTaskDashboard" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($tasksall) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
    <thead>
        <tr class="text-bg-secondary">
            <th>{{ __('Subject') }}</th>
            <th>{{ __('Start Date') }}</th>
            <th>{{ __('End Date') }}</th>
            <th>{{ __('Priority') }}</th>
            <th>{{ __('Related App') }}</th>
            <th>{{ __('Assigned To') }}</th>
            <th>{{ __('Status') }}</th>
            <th>{{ __('Note') }}</th>
            <th>{{ __('Created By') }}</th>
            <th>{{ __('Updated by') }}</th>
            <th>{{__('Options') }}</th>
        </tr>
    </thead>
    
    <tbody>
        @if (count($tasksall) > 0)
            @foreach ($tasksall as $task)
            
                <tr data-entry-id="{{ $task->id }}">
                    <td><a href="{{ route('task.show',[$task->id]) }}" class="btn btn-sm btn-outline-info text-dark">{{ $task->subject }}</a></td>
                    <td>{{ $task->start_date }}</td>
                    <td>{{ $task->end_date }}</td>
                    <td>{{ $task->priority }}</td>
                    <td>{!! $task->taskAppName['name'] ?? ''!!}</td>
                    <td>{!! $task->taskUserName['name'] ?? ''!!}</td>
                    @if ($task->status === 'Active')
                    <td><div class="text-bg-success p-2">{{ $task->status }}</div></td>
                    @else
                    <td><div class="text-bg-danger p-2">{{ $task->status }}</div></td>
                    @endif
                    <td>{!! str_limit($task->note, 25) !!}</td>
                    <td>{!! $task->taskUserName['name'] ?? ''!!}</td>
                    <td>{!! $task->taskUserName['name'] ?? ''!!}</td>
                    <td>
                        <div class="input-group">
                            <!-- <a href="{{ route('task.show',[$task->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a> -->
                            <a href="{{ route('task.edit',[$task->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                            <form method="POST" action="{{ route('task.destroy',[$task->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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