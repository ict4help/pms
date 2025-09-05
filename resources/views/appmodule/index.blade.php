@extends('layouts.app')

@section('content')

@php 
use App\Models\Module;
use Illuminate\Support\Str;
@endphp

@if(Auth::user()->role_id == 1)

<title>{{ __('Module | Execute') }}</title>

<div class="container-fluid shadow p-2 text-start">

    <div class="text-left fs-4"><b>{{ __('Module') }} | {{ __('Execute') }}</b></div><hr>

        <div class="row text-center justify-content-center">
            <div class="col-12">
                <div class="card p-4 mb-4">
                    <div class="h4 p-2 text-success text-center border-bottom border-danger">Module Commands</div>
                    <div class="row justify-content-center">
                        <div class="col-sm-4 col-md-2 mb-4">
                            <form action="{{ route('appmodule.create') }}" method="post" enctype="multipart/form-data" id="tableCheckForm">
                                @csrf
                                <label class="input-group mb-2" for="moduleName">Create Module:</label>
                                <input type="text" name="modulename" id="moduleName" class="form-control" aria-label="moduleName" autofocus pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="one word...">
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                                <div id="result" style="margin-top: 10px; font-weight: bold;"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($appmodules) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('App Name') }}</th>
                    <th>{{ __('Module Name') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Version') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($appmodules) > 0)
                    @foreach ($appmodules as $appmodule)
                    
                        <tr data-entry-id="{{ $appmodule->id }}">
                            <td>{{ $appmodule->id }}</td>
                            <td>{{ $appmodule->appname }}</td>
                            <td>{{ $appmodule->modulename }}</td>
                            <td>
                                <form enctype="multipart/form-data" method="POST" action="{{ route('appmodule.changeStatus', $appmodule->id) }}">
                                    @csrf
                                    @method('POST')
                                    <input type="text" hidden name="status" value="{{ $appmodule->status }}">
                                    <button class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Change Status')}}">{{ $appmodule->status }}</button>
                                </form>
                            </td>
                            <td>{{ $appmodule->moduleversion }}</td>
                            <td>{!! $appmodule->moduleUserName['name'] ?? ''!!}</td>
                            <td>{!! $appmodule->moduleUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('appmodule.show',[$appmodule->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></a>
                                    <a href="{{ route('appmodule.edit',[$appmodule->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></a>
                                    <form method="POST" action="{{ route('appmodule.destroy',[$appmodule->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></button>
                                    </form>
                                    <form method="POST" action="{{ route('appmodule.mcv',[$appmodule->id]) }}" style="display: inline;">
                                    @csrf
                                        <div class="input-group input-group-sm ms-2">
                                            <input type="text" name="createmodulemcv" id="createModuleMCV" class="form-control" aria-label="createModuleMCV" minlength="4" maxlength="45" pattern="^[A-Z][a-z]*$" title="Create new MCV inside Module. First letter uppercase, next lowercase (letters only allowed)" placeholder="Module MCV" oninput="this.value = this.value.replace(/[^a-zA-Z]/g, '').replace(/^(.)/, (m) => m.toUpperCase()).replace(/(.)(.*)/, (m, p1, p2) => p1 + p2.toLowerCase())" required>
                                            <button class="btn btn-sm btn-outline-dark" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Create MCV')}}" onclick="return confirm('{{__('Confirm MCV Creation')}}');"><i class="bi bi-plus-square"></i></button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('appmodule.migrateMCV',[$appmodule->id]) }}" style="display: inline;" onclick="return confirm('{{__('Confirm Migration \n Before Confirm check if the table is filled up with data.')}}');">
                                    @csrf                                    
                                    <button class="btn btn-sm btn-outline-success ms-2" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Migrate MCV')}}"><i class="bi bi-database-add"></i></button>
                                    </form>

                                    <form method="POST" action="{{ route('appmodule.migrateModule',[$appmodule->id]) }}" style="display: inline;" onclick="return confirm('{{__('Confirm Migration \n Before Confirm check if the table is filled up with data.')}}');">
                                    @csrf                                    
                                    <button class="btn btn-sm btn-outline-success ms-4" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Migrate ')}}{{$appmodule->modulename}}"><i class="bi bi-database-add"></i></button>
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
    const input = document.getElementById('moduleName');
    const resultDiv = document.getElementById('result');
    let typingTimer;

    input.addEventListener('keyup', function () {
        clearTimeout(typingTimer);

        const tableName = input.value.trim();
        if (tableName === "") {
            resultDiv.textContent = "";
            return;
        }

        typingTimer = setTimeout(() => {
            fetch("{{ route('check.table') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ modulename: tableName })
            })
            .then(response => response.json())
            .then(data => {
                resultDiv.textContent = data.message;
                resultDiv.style.color = data.exists ? "red" : "green";
            })
            .catch(err => {
                resultDiv.textContent = "⚠️ Error checking table.";
                resultDiv.style.color = "orange";
            });
        }, 500); // wait 500ms after typing stops
    });
</script>

<!-- No space -->
<script>
    ['moduleName', 'createModuleMCV'].forEach(function(id) {
        document.getElementById(id).addEventListener('keypress', function(e) {
            if (e.key === ' ') {
                e.preventDefault();
            }
        });
    });
</script>
@endsection