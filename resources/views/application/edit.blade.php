@extends('layouts.app')

@section('title', __('Application | Edit'))

@section('content')

@if(Auth::user()->role_id == 1)

<div class="shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Application') }} | {{ __('Edit') }}</b></div><br>

    <form enctype="multipart/form-data" method="POST" action="{{ route('application.update', $application->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appName">{{ __('Application Name') }}</label>
                <input type="text" name="name" value="{{ old('name', $application->name ?? '') }}" id="appName" class="form-control" aria-label="appName" required="true">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="modelName">{{ __('Module Name - Must be exactly as the Module Name created in MCV') }}</label>
                <input type="text" name="modelname" value="{{ old('modelname', $application->modelname ?? '') }}" id="modelName" class="form-control" aria-label="modelName" autocomplete="modelname" autofocus pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/^(.)/, c => c.toUpperCase())" required placeholder="One word - PascalCase, no numbers or special characters">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="status">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusInvoice" aria-label="statusInvoice" required>
                    @php
                        $status1 = ['Enabled', 'Disabled'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $application->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="hasChild">{{ __('Has Submenu') }}</label>
                <select class="form-select" name="haschild" id="hasChild" aria-label="hasChild" required>
                    @php
                        $haschilds = ['YES', 'NO'];
                    @endphp
                    @foreach ($haschilds as $haschild)
                        <option value="{{ $haschild }}" {{ $application->haschild === $haschild ? 'selected' : '' }}>
                            {{ $haschild }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appparentId">{{ __('Parent App') }}</label>
                    <select class="form-select" name="appparent_id" id="appparentId" aria-label="appparentId" required="true">
                        @if($application->appparent_id === 'N/A')
                        <option value="N/A" selected>N/A</option>
                        @else
                        <option value="{{ $application->appparent_id }}" selected>{!! $application->appParentName['name'] ?? ''!!}</option>
                        @endif
                        <option value="N/A">N/A</option>
                    @foreach($apps as $app) <option value="{{ $app->id }}">{{ $app->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appRoute">{{ __('Application Route') }}</label>
                <input type="text" name="approute" value="{{ old('approute', $application->approute ?? '') }}" id="appRoute" class="form-control" aria-label="appRoute" placeholder="application.index">
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="appTable">{{ __('Application Table') }}</label>
                <input type="text" name="apptable" value="{{ old('apptable', $application->apptable ?? '') }}" id="appTable" class="form-control" aria-label="appTable" placeholder="tests" required="true">
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <div class="mb-2 input-group">
                    <label class="input-group mb-1" for="appIcon">{{ __('Application Icon') }}</label>
                    <input type="text" name="appicon" value="{{ old('appicon', $application->appicon ?? '') }}" id="appIcon" class="form-control" aria-label="appIcon" placeholder="bi bi-house" required="true"><span class="input-group-text" id="basic-addon1"><a href="https://icons.getbootstrap.com/" target="_blank" class="text-dark"><i class="bi bi-link"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="appPosition">{{ __('Position') }}</label>
                <input type="text" name="appposition" value="{{ old('appposition', $application->appposition ?? '') }}" id="appPosition" class="form-control" aria-label="appPosition" placeholder="Last position is {{$lastposition}}" required="true">
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="taskApp">{{ __('Task') }}</label>
                <select class="form-select" name="task" id="taskApp" aria-label="taskApp" required>
                    @php
                        $tasks = ['YES', 'NO'];
                    @endphp
                    @foreach ($tasks as $task)
                        <option value="{{ $task }}" {{ $application->task === $task ? 'selected' : '' }}>
                            {{ $task }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><hr>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Update') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('application.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop