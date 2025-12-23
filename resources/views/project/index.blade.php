@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('Project'))

@section('content')

@if(auth()->user()->isUser(App\Models\Project::class))

<div class="shadow p-3 text-start">

    <div class="fs-4"><b>{{ __('Project')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('project.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>
        @include('project.index_top')
        
    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($projects) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Overdue') }}</th>
                    <th>{{ __('Project Name') }}</th>
                    <th>{{ __('Customer Name') }}</th>
                    <th>{{ __('Assigned To') }}</th>
                    <th>{{ __('Billing Type') }}</th>
                    <th>{{ __('Project Value') }}</th>
                    <th>{{ __('Estimated Hours') }}</th>
                    <th>{{ __('Start Date') }}</th>
                    <th>{{ __('End Date') }}</th>
                    <th>{{ __('Stage') }}</th>                    
                    <th>{{ __('Description') }}</th>
                    <th>{{ __('Terms') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($projects) > 0)
                    @foreach ($projects as $project)
                    
                        <tr data-entry-id="{{ $project->id }}">
                            <td>{{ $project->id }}</td>
                            <td>
                                <form enctype="multipart/form-data" id="projectForm_{{ $project->id }}" action="{{ route('project.changeprojectStatus', $project->id) }}" method="POST" style="display: inline;">
                                    @csrf

                                <select class="form-select" name="status" id="projectStatus_{{ $project->id }}" aria-label="projectStatus" required="true">
                                    <option {{ ($project->status == 'Active') ? 'selected' : '' }} value="{{ __('Active') }}">{{ __('Active') }}</option>
                                    <option {{ ($project->status == 'Inactive') ? 'selected' : '' }} value="{{ __('Inactive') }}">{{ __('Inactive') }}</option>
                                </select>                                
                                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                                    <button type="submit" id="submitBtn_{{ $project->id }}" hidden></button>
                                </form>

                                <script>
                                    document.getElementById("projectStatus_{{ $project->id }}").addEventListener("change", function() {
                                        document.getElementById("submitBtn_{{ $project->id }}").click();
                                    });
                                </script>
                            </td>
                            <?php
                            $projectenddate = Carbon::parse($project->end_date)->format('Y-m-d');
                            $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($projectenddate);
                            ?>
                            @if ($project->stage == 'In Progress' AND $project->status == 'Active' AND $overdue < 0)
                            <td>{{ $overdue }} days <i class="bi bi-bell text-danger"></i></td>
                            @else
                            <td>N/A <i class="bi bi-bell text-success"></i></td>
                            @endif
                            <td>{{ $project->name }}</td>
                            <td>{!! $project->projectCustomerName['name'] ?? ''!!}</td>
                            <td>{!! $project->projectUserAssigned['name'] ?? ''!!}</td>
                            <td>{{ $project->billingtype }}</td>
                            <td>{{ $project->pvalue }}</td>
                            <td>{{ $project->ehours }}</td>
                            <td>{{ $project->start_date }}</td>
                            <td>{{ $project->end_date }}</td>
                            <td>{{ $project->stage }}</td>                            
                            <td>{!! str_limit($project->description, 25) !!}</td>
                            <td>{!! str_limit($project->project_terms, 25) !!}</td>
                            <td>{!! $project->projectUserName['name'] ?? ''!!}</td>
                            <td>{!! $project->projectUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('project.show',[$project->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('project.edit',[$project->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('project.destroy',[$project->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                    <a href="{{ route('project.cloneProject',[$project->id]) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Clone" onclick="return confirm('{{__('Clone Confirm')}}');"><i class="bi bi-copy"></i></a>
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

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('project.mass_destroy') }}';
    </script>

@endsection