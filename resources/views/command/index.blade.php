@extends('layouts.app')

@section('title', __('Command'))

@section('content')

@if(Auth::user()->role_id == 1)

<x-blade-header title="Command Execute" />

        <div class="row text-center justify-content-center">
            <div class="col-12">
                <div class="card p-4 mb-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <form action="{{ route('artisancommands') }}" method="GET" style="display: inline;" class="no-change-detection mb-3" onsubmit="return confirm('Are you sure you want to run the artisan commands?');">
                            @csrf
                            <span class="h4 p-2 text-success border-danger border-bottom">Artisan Commands
                            <button type="submit" class="btn btn-sm btn-danger">
                                {{ __('Run All') }}
                            </button></span>
                        </form>
                        <form action="{{ route('update.cleanup') }}" method="POST" style="display: inline;" class="no-change-detection mb-3" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                            @csrf
                            <span class="h4 p-2 text-success border-danger border-bottom">Update - Logs Cleanup & Artisan Commands
                            <button type="submit" class="btn btn-sm btn-danger">
                                {{ __('Run All') }}
                            </button></span>
                        </form>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-sm-4 col-md-4 col-lg-2 mb-4">
                            <form action="{{ route('cacheclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="cacheClear">Cache Clear:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-2 mb-4">
                            <form action="{{ route('configclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="configClear">Config Clear:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-2 mb-4">
                            <form action="{{ route('viewclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="configClear">Views Clear:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-2 mb-4">
                            <form action="{{ route('composer-dump-autoload') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="composerDumpAutoload">Dump-Autoload:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-2 mb-4">
                            <form action="{{ route('routeclear') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <label class="input-group mb-2" for="routeClear">Route Clear:</label>
                                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                            </form>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-2 mb-4">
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
    {{ __('Forbiden access') }}
    </div>
@endif
@stop