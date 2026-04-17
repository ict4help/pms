@extends('layouts.app')

@section('title', __('Permission'))

@section('content')

@if(Auth::user()->canRead())

<div class="shadow p-3 text-start">

    <div class="fs-4"><b>{{ __('Permission')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('permission.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button>
        <!-- <button class="btn btn-sm btn-success text-white"><a href="{{route('permission.editPermission')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('EDIT') }}</b></a></button> -->
    </div><hr>

    <div class="row">
        <!-- COPY FORM -->
        <div class="col-md-6">                       
            <div class="card">
                <div class="card-header">
                    <div class="bg-success text-white text-center">Copy User Permissions</div>
                </div>
                <div class="card-body">
                    <form enctype="multipart/form-data" action="{{ route('permissions.copy') }}" method="POST">
                        @csrf 
                        <div class="row">
                            <div class="col-md-4 mt-2">
                                <label class="form-label">From User</label>
                                <select name="from_user_id" class="form-select" required>
                                    <option value="">Select user</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->name }} [{{ $user->username }}] - {{ $user->userTeam->name ?? 'No Team' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mt-2">
                                <label class="form-label">To User</label>
                                <select name="to_user_id" class="form-select">
                                    <option value="">Select user</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mt-2">
                                <label class="form-label">Option</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    Copy Permissions
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    

        <!-- REMOVE FORM -->
        <div class="col-md-6">                       
            <div class="card">
                <div class="card-header">
                    <div class="bg-warning text-center">Remove User Permissions</div>
                </div>
                <div class="card-body">
                    <form enctype="multipart/form-data" action="{{ route('permissions.remove') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mt-2">
                                <label class="form-label">User</label>
                                <select name="from_user_id" class="form-select" required>
                                    <option value="">Select user</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mt-2">
                                <label class="form-label">Option</label>
                                <button type="submit" class="btn btn-danger w-100">
                                    Remove Permissions
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($permissions) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('User Name') }}</th>
                    <th>{{ __('App Name') }}</th>
                    <th>{{ __('Write') }}</th>
                    <th>{{ __('Read') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($permissions) > 0)
                    @foreach ($permissions as $permission)
                    
                        <tr data-entry-id="{{ $permission->id }}">
                            <td>{{ $permission->id }}</td>
                            <td>{!! $permission->permissionUser['name'] ?? ''!!}</td>
                            <td>{!! $permission->permissionAppName['name'] ?? ''!!}</td>
                            <!-- <td>{{ $permission->app_write }}</td> -->
                            <td>                                
                                <form enctype="multipart/form-data" class="row col-12" id="Write{{ $permission->id }}" method="POST" action="{{ route('permission.changePermissionWrite', $permission->id) }}">
                                @csrf
                                    <div class="col-10 text-center">
                                        @if($permission->app_write == '1')
                                        <input checked type="checkbox" name="app_write" id="appWrite" class="form-check-input" aria-label="appWrite" onclick="document.getElementById('Write{{ $permission->id }}').submit();" style="width: 20px; height: 20px;">
                                        &nbsp;&nbsp;&nbsp;
                                        @else
                                        <input type="checkbox" name="app_write" id="appWrite" class="form-check-input" aria-label="appWrite" onclick="document.getElementById('Write{{ $permission->id }}').submit();" style="width: 20px; height: 20px;">
                                        &nbsp;&nbsp;&nbsp;
                                        @endif
                                        
                                        <button type="submit" class="bi bi-check2-circle" style="height: 30px; width: 30px" onclick="document.getElementById('Write{{ $permission->id }}').submit();"></button>
                                    </div>
                                </form>
                            </td>
                            <!-- <td>{{ $permission->app_read }}</td> -->
                            <td>
                                <form enctype="multipart/form-data" class="row col-12" id="Read{{ $permission->id }}" method="POST" action="{{ route('permission.changePermissionRead', $permission->id) }}">
                                @csrf
                                    <div class="col-10 text-center">
                                        @if($permission->app_read == '1')
                                        <input checked type="checkbox" name="app_read" id="appRead" class="form-check-input" aria-label="appRead" onclick="document.getElementById('Read{{ $permission->id }}').submit();" style="width: 20px; height: 20px;">
                                        &nbsp;&nbsp;&nbsp;
                                        @else
                                        <input type="checkbox" name="app_read" id="appRead" class="form-check-input" aria-label="appRead" onclick="document.getElementById('Read{{ $permission->id }}').submit();" style="width: 20px; height: 20px;">
                                        &nbsp;&nbsp;&nbsp;
                                        @endif

                                        <button type="submit" class="bi bi-check2-circle" style="height: 30px; width: 30px" onclick="document.getElementById('Read{{ $permission->id }}').submit();"></button>
                                    </div>
                                </form>
                            </td>
                            <td>{!! $permission->permissionUserName['name'] ?? ''!!}</td>
                            <td>{!! $permission->permissionUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-permission">
                                    <!-- <a href="{{ route('permission.show',[$permission->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></a> -->
                                    <a href="{{ route('permission.edit',[$permission->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></a>
                                    <form method="POST" action="{{ route('permission.destroy',[$permission->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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

@section('javascript')