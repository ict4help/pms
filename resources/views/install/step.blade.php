@extends('layouts.app')

@section('content')

<div class="container col-sm-3 col-offset-4 mt-5">
    <h2 class="text-center mb-4">Installation Wizard</h2>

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
        <div class="progress">
            <div class="progress-bar {{ $step == '3' ? 'bg-success' : '' }}" role="progressbar" style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                Step {{ $step }} of 3
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link @if($step === '1') active @endif" id="step1-tab" data-bs-toggle="tab" href="#step1">Step 1</a>
        </li>
        <li class="nav-item">
            <a class="nav-link @if($step === '2') active @endif" id="step2-tab" data-bs-toggle="tab" href="#step2">Step 2</a>
        </li>
        <li class="nav-item">
            <a class="nav-link @if($step === '3') active @endif" id="step3-tab" data-bs-toggle="tab" href="#step3">Finish</a>
        </li>
    </ul>

    <div class="tab-content mt-3">
        <div class="tab-pane fade @if($step === '1') show active @endif" id="step1">@include('install.step1')</div>
        <div class="tab-pane fade @if($step === '2') show active @endif" id="step2">@include('install.step2')</div>
        <div class="tab-pane fade @if($step === '3') show active @endif" id="step3">@include('install.done')</div>
    </div>

</div>

@endsection