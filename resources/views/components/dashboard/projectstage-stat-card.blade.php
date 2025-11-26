@php
    $stageColors = [
        'Not Started' => '#6c757d',  // gray
        'In Progress' => '#0d6efd',  // blue
        'On Hold'     => '#ffc107',  // yellow
        'Cancelled'   => '#dc3545',  // red
        'Finished'    => '#198754',  // green
    ];
@endphp

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-5 g-3 justify-content-center">
    @foreach($projectsByStage as $stage => $projects)
        <div class="col mb-4">
            <div class="card shadow-sm">

                <div class="card-header text-center text-white fw-bold" style="background: {{ $stageColors[$stage] ?? '#6c757d' }};">
                    {{ $stage }} ({{ count($projects) }})
                </div>

                <div class="card-body project-stage"
                     data-stage="{{ $stage }}"
                     style="min-height: 250px; background:#fafafa;">

                    @forelse($projects as $project)

                        <div class="card mb-2 p-2 draggable-item draggable-project"
                             data-id="{{ $project->id }}"
                             style="cursor: grab;">

                            <div class="fw-bold">{{ $project->name }}</div>

                            <div class="small text-muted">
                                Assigned: {{ optional($project->assignedUser)->name ?? 'N/A' }} <br>
                                End: {{ $project->end_date }}
                            </div>
                        </div>

                    @empty
                        <div class="empty-stage text-center text-muted" style="padding: 40px 0;">
                            No projects
                        </div>
                    @endforelse

                </div>

            </div>
        </div>
    @endforeach
</div>
