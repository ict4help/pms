@extends('layouts.app')

@section('content')

<?php use Modules\EFactura\Models\EFactura;?>

@if(EFactura::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('eFactura | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('eFactura')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <form method="POST" action="{{route('efactura.generateUBL')}}" style="display: inline;">
            @csrf
            <input type="hidden" name="invoice" value="INV-1">
            <button class="btn btn-sm btn-dark text-white float-end"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('XML') }}</b></a></button>
        </form>
    </div><hr>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop
