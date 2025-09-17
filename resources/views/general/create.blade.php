@extends('layouts.app')

@section('title', __('General | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\General::class) OR Auth::user()->role_id == 1)

Hi there

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop