@extends('layouts.app')

@section('content')

<?php use App\Models\UserAction;?>

@if(UserAction::isAdmin())

<title>{{ __('UserAction') }}  {{ __('View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('UserAction')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <a href="{{ route('useraction.DeleteAll') }}" class="btn btn-danger" onclick="return confirm('{{__('Delete Confirm')}}');">{{__('Delete All')}}</a>
    </div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($useractions) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                    <tr>
                        <!-- <th style="text-align:center;"><input type="checkbox" id="select-all" /></th> -->
                        <th>{{ __('ID') }}</th>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Username') }}</th>
                        <th>{{ __('Action') }}</th>
                        <th>{{ __('App Table') }}</th>
                        <th>{{ __('Model Rec ID') }}</th>
                        <th>{{ __('Record IP') }}</th>
                        <th>{{ __('Created_at') }}</th>
                        <th>{{ __('Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($useractions) > 0)
                        @foreach ($useractions as $useraction)
                            <tr data-entry-id="{{ $useraction->id }}">
                                <td>{{ $useraction->id }}</td>
                                <td>{!! $useraction->userActionName['name'] ?? ''!!}</td>
                                <td>{{ $useraction->user_name }}</td>
                                <td>{{ $useraction->action }}</td>
                                <td>{{ $useraction->app_table }}</td>
                                <td>{{ $useraction->model_id }}</td>
                                <td>{{ $useraction->ip }}</td>
                                <td>{{ $useraction->created_at }}</td>
                                <td>
                                    <div class="input-group">
                                        <form method="POST" action="{{ route('useraction.destroy',[$useraction->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access on this page. Please contact the Admin!') }}
    </div>
@endif
@stop