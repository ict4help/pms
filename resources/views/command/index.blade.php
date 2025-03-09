@extends('layouts.app')

@section('content')

<?php use App\Models\Command;?>

@if(Auth::user()->role_id == 1)

<title>{{ __('Command | Execute') }}</title>

<div class="container shadow p-2 text-start">

    <div class="text-left fs-4"><b>{{ __('Command') }} | {{ __('Execute') }}</b></div><hr>

        <div class="row">
            <div class="col-12">
                <div class="card p-4 mb-4 border-left-success">
                    <div class="h4 p-2 text-success text-center border-bottom border-danger">Artisan Commands</div>
                    <div class="row">
                        <div class="col">
                            <form action="{{ route('cacheclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label for="cacheClear">Cache Clear:</label>
                                <br><br>
                                <button type="submit" class="btn btn-sm btn-success">Action</button>
                            </form>
                        </div>
                        <div class="col">
                            <form action="{{ route('configclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label for="configClear">Config Clear:</label>
                                <br><br>
                                <button type="submit" class="btn btn-sm btn-success">Action</button>
                            </form>
                        </div>
                        <div class="col">
                            <form action="{{ route('composer-dump-autoload') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label for="composerDumpAutoload">Composer Dump-Autoload:</label>
                                <br><br>
                                <button type="submit" class="btn btn-sm btn-success">Action</button>
                            </form>
                        </div>
                        <div class="col">
                            <form action="{{ route('routeclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label for="routeClear">Route Clear:</label>
                                <br><br>
                                <button type="submit" class="btn btn-sm btn-success">Action</button>
                            </form>
                        </div>
                        <div class="col">
                            <form action="{{ route('keygenerate') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label for="keyGenerate">Key Generate:</label>
                                <br><br>
                                <button type="submit" class="btn btn-sm btn-success">Action</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop