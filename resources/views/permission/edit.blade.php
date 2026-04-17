@extends('layouts.app')

@section('title', __('Permission | Edit'))

@section('content')

@if(Auth::user()->canWrite())

<x-blade-header title="Permission" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('permission.update', $permission->id) }}">
    @csrf
    @method('PUT')

        <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="p-3">
        <table class="display table table-striped table-bordered table-hover table-condensed table-responsive text-start" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('User') }}</th>
                    <th>{{ __('Application') }}</th>
                    <th>{{ __('Write') }}</th>
                    <th>{{ __('Read') }}</th>
                </tr>
            </thead>
            
            <tbody>
                <tr>
                    <td>
                        <select class="form-select" name="user_id" id="userId" aria-label="userId" required>
                            <option value="" disabled {{ old('user_id') ? '' : 'selected' }}>{{ __('Select...') }}</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" 
                                    {{ (old('user_id', $permission->user_id) == $user->id) ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <!-- <select class="form-select" name="app_id[]" id="appId" aria-label="appId" multiple="true" size="20">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach ($apps as $app)<option value="{{ $app->id }}" required>{{ $app->name }}</option>@endforeach
                        </select> -->
                        <select class="form-select" name="app_id" id="appId" aria-label="appId" required>
                            <option value="" disabled {{ old('app_id') ? '' : 'selected' }}>{{ __('Select...') }}</option>
                            @foreach($apps as $app)
                                <option value="{{ $app->id }}" 
                                    {{ (old('app_id', $permission->app_id) == $app->id) ? 'selected' : '' }}>
                                    {{ $app->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="checkbox" name="app_write" id="appWrite" class="form-check-input" aria-label="appWrite" {{ $permission->app_write == 1 ? 'checked' : '' }}>
                    </td>
                    <td>
                        <!-- <input type="checkbox" name="app_read" value="{{ $permission->app_read == 1 ? 'checked' : '' }}" id="appRead" class="form-check-input" aria-label="appRead"> -->
                        <input type="checkbox" name="app_read" id="appRead" class="form-check-input" aria-label="appRead" required {{ $permission->app_read == 1 ? 'checked' : '' }}>
                    </td>
                </tr>  
            </tbody>
        </table>
    </div>
    <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('permission.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </form>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop