<?php
use Carbon\Carbon as Carbon;
?>
<table id="exampleProjectDashboard" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($projectsall) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
    <thead>
        <tr class="text-bg-secondary">
            <th>{{ __('Project Name') }}</th>
            <th>{{ __('Customer Name') }}</th>
            <th>{{ __('Assigned To') }}</th>
            <th>{{ __('Billing Type') }}</th>
            <th>{{ __('Project Value') }}</th>
            <th>{{ __('Estimated Hours') }}</th>
            <th>{{ __('Start Date') }}</th>
            <th>{{ __('End Date') }}</th>
            <th>{{ __('Stage') }}</th>
            <th>{{ __('Status') }}</th>
            <th>{{ __('Left - Overdue') }}</th>
            <th>{{ __('Description') }}</th>
            <th>{{ __('Created By') }}</th>
            <th>{{ __('Updated_by') }}</th>
            <th>{{__('Options') }}</th>
        </tr>
    </thead>
    
    <tbody>
        @if (count($projectsall) > 0)
            @foreach ($projectsall as $project)
            
                <tr data-entry-id="{{ $project->id }}">
                    <td>{{ $project->name }}</td>
                    <td>{!! $project->projectCustomerName['name'] ?? ''!!}</td>
                    <td>{!! $project->projectUserName['name'] ?? ''!!}</td>
                    <td>{{ $project->billingtype }}</td>
                    <td>{{ $project->pvalue }}</td>
                    <td>{{ $project->ehours }}</td>
                    <td>{{ $project->start_date }}</td>
                    <td>{{ $project->end_date }}</td>
                    <td>{{ $project->stage }}</td>
                    <td>{{ $project->status }}</td>
                    <?php
                    $projectenddate = Carbon::parse($project->end_date)->format('Y-m-d');
                    $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($projectenddate);
                    ?>
                    @if ($overdue < 0)
                    <td>{{ $overdue }} days <i class="bi bi-bell text-danger"></i></td>
                    @else
                    <td>{{ $overdue }} days <i class="bi bi-bell text-success"></i></td>
                    @endif
                    <td>{!! str_limit($project->description, 25) !!}</td>
                    <td>{!! $project->projectUserName['name'] ?? ''!!}</td>
                    <td>{!! $project->projectUserName['name'] ?? ''!!}</td>
                    <td>
                        <div class="input-group">
                            <a href="{{ route('project.show',[$project->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                            <a href="{{ route('project.edit',[$project->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                            <form method="POST" action="{{ route('project.destroy',[$project->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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