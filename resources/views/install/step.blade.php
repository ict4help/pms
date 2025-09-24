@extends('layouts.app')

<header class="container-fluid shadow-sm sticky-top"
        style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
    <div class="container text-center py-4 text-white">
        <h1 class="fw-bold mb-0" style="font-family: Monotype Corsiva; font-size: 8rem;">Allinside</h1>
        <p class="fs-4">Project Management System</p>        
    </div>
</header>

@section('content')
<div class="container" style="max-width: 600px;">
    
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">
            
            <h2 class="text-center mb-4 fw-semibold">Installation Wizard</h2>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @php
                $progress = [
                    '1' => 33,
                    '2' => 66,
                    '3' => 100,
                ][$step] ?? 0;
            @endphp

            <div class="mb-4">
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar {{ $step == '3' ? 'bg-success' : 'bg-primary' }} fw-semibold"
                         role="progressbar"
                         style="width: {{ $progress }}%;"
                         aria-valuenow="{{ $progress }}"
                         aria-valuemin="0"
                         aria-valuemax="100">
                        Step {{ $step }} of 3
                    </div>
                </div>
            </div>

            <ul class="nav nav-tabs justify-content-center">
                <li class="nav-item">
                    <a class="nav-link @if($step === '1') active @endif" href="#step1" data-bs-toggle="tab">Step 1</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if($step === '2') active @endif" href="#step2" data-bs-toggle="tab">Step 2</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if($step === '3') active @endif" href="#step3" data-bs-toggle="tab">Finish</a>
                </li>
            </ul>

            <div class="tab-content mt-4">
                <div class="tab-pane fade @if($step === '1') show active @endif" id="step1">@include('install.step1')</div>
                <div class="tab-pane fade @if($step === '2') show active @endif" id="step2">@include('install.step2')</div>
                <div class="tab-pane fade @if($step === '3') show active @endif" id="step3">@include('install.done')</div>
            </div>
            
        </div>
    </div>
</div>
@endsection
