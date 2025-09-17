@extends('layouts.app')

@section('title', __('Command'))

@section('content')

@if(Auth::user()->role_id == 1)

<title>{{ __('Command | Execute') }}</title>

<div class="container-fluid shadow p-2 text-start">

    <div class="text-left fs-4"><b>{{ __('Command') }} | {{ __('Execute') }}</b></div><hr>

        <div class="row text-center justify-content-center">
            <div class="col-12">
                <div class="card p-4 mb-4">
                    <div class="h4 p-2 text-success text-center border-bottom border-danger">Artisan Commands</div>
                    <div class="row justify-content-center">
                        <div class="col-sm-4 col-md-2 mb-4">
                            <form action="{{ route('cacheclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="cacheClear">Cache Clear:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-2 mb-4">
                            <form action="{{ route('configclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="configClear">Config Clear:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-2 mb-4">
                            <form action="{{ route('viewclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="configClear">Views Clear:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-2 mb-4">
                            <form action="{{ route('composer-dump-autoload') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="composerDumpAutoload">Dump-Autoload:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-2 mb-4">
                            <form action="{{ route('routeclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="routeClear">Route Clear:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-2 mb-4">
                            <form action="{{ route('keygenerate') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="input-group">
                                    <label class="input-group mb-2" for="keyGenerate">Key Generate:</label>
                                    <button type="submit" class="btn btn-sm btn-success form-control rounded" style="height: 28px;">Action</button>
                                    <span><i class="btn bi bi-exclamation-circle float-end" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('After generating the key you will be logged out.') }}"></i></span>
                                </div>                              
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