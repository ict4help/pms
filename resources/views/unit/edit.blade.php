@extends('layouts.app')

@section('title', __('Unit | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Unit::class))

<x-blade-header title="Unit" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('unit.update', $unit->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="unitName">{{ __('Unit Name') }}</label>
                <input type="text" name="unitname" value="{{ $unit->unitname }}" id="unitName" class="form-control" aria-label="unitName" placeholder="" required>
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="unittatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="unittatus" aria-label="unittatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $unit->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('unit.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop