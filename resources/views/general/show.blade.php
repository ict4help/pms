@extends('layouts.app')

@section('content')

<?php use App\Models\General;?>

@if(General::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('General') }}</title>

Hi there

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop