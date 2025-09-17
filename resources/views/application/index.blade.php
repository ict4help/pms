@extends('layouts.app')

@section('title', __('Application'))

@section('content')

@if(Auth::user()->role_id == 1)

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Application')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('application.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="applicationTable" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($applications) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Model Name') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Has Submenu') }}</th>
                    <th>{{ __('Parent App') }}</th>
                    <th>{{ __('Route') }}</th>
                    <th>{{ __('Table') }}</th>
                    <th>{{ __('Icon') }}</th>
                    <th>{{ __('Position') }}</th>
                    <th>{{ __('Task') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody id="sortable">
                @if (count($applications) > 0)
                    @foreach ($applications as $application)
                    
                        <tr data-entry-id="{{ $application->id }}">
                            @if ($application->appparent_id == 'N/A')
                            <td>
                                {{ str_pad($application->id, 2, '0', STR_PAD_LEFT) }}<span class="drag-handle" style="cursor: grab; margin-left: 8px;">&#9776;</span>
                            </td> <!-- We add digits in front of 1, 2..9 to order by ID well -->
                            @else
                            <td>
                                {{ str_pad($application->id, 2, '0', STR_PAD_LEFT) }} <!-- We allow to drag only if is parent menu -->
                            </td>
                            @endif
                            <td>{{ $application->name }}</td>
                            <td>{{ $application->modelname }}</td>
                            <td>{{ $application->status }}</td>
                            <td>{{ $application->haschild }}</td>
                            <td>{{ $application->appparent_id }}</td>
                            <td>{{ $application->approute }}</td>
                            <td>{{ $application->apptable }}</td>
                            <td>{{ $application->appicon }}</td>
                            <td>{{ $application->appposition }}</td>
                            <td>{{ $application->task }}</td>
                            <td>{!! $application->applicationUserName['name'] ?? ''!!}</td>
                            <td>{!! $application->applicationUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('application.show',[$application->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('application.edit',[$application->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('application.destroy',[$application->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('application.mass_destroy') }}';
    </script>

    <script type="text/javascript" >
        $('#applicationTable').DataTable({
            layout: {
              topStart: {
                  buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
              }
            },
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
            pageLength: 100,  // Set default number of rows per page
            scrollX: true,
            responsive: true,
            order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
            //columnDefs: [{ width: '2%', targets: 0 }] //the width of an column (e.g. 0 is first one)
        });
    </script>

    <!-- Rearrange the menu possition items -->
    <!-- Include SortableJS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <!-- <script>
        document.addEventListener("DOMContentLoaded", function () {
            let el = document.getElementById('sortable');

            Sortable.create(el, {
                animation: 150,
                onEnd: function (evt) {
                    evt.preventDefault(); // stops form submissions
                    evt.stopPropagation(); // stops bubbling events

                    let order = [];
                    document.querySelectorAll('#sortable tr').forEach((row, index) => {
                        order.push({
                            id: row.getAttribute('data-entry-id'),
                            appposition: index + 1
                        });
                    });

                    fetch("{{ route('application.reorder') }}", {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ order: order })
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log(data);
                        location.reload();  // <-- refresh page after success
                    })
                    .catch(err => console.error(err));
                }
            });
        });
    </script> -->

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let el = document.getElementById('sortable');

            Sortable.create(el, {
                animation: 150,
                handle: ".drag-handle", // only drag using handle
                filter: ".non-draggable", // rows with this class won't move
                onEnd: function (evt) {
                    evt.preventDefault(); 
                    evt.stopPropagation();

                    let order = [];
                    document.querySelectorAll('#sortable tr').forEach((row, index) => {
                        if (!row.classList.contains("non-draggable")) {
                            order.push({
                                id: row.getAttribute('data-entry-id'),
                                appposition: index + 1
                            });
                        }
                    });

                    fetch("{{ route('application.reorder') }}", {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ order: order })
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log(data);
                        if (data.status === "success") {
                            location.reload();  // refresh only on success
                        }
                    })
                    .catch(err => console.error(err));
                }
            });
        });
    </script>


@endsection