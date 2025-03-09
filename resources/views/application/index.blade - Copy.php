@extends('layouts.app')

@section('content')

<?php use App\Models\Application as Application; ?>

<title>{{ __('Application | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="input-group p-1">
        <label class="form-control bg-success text-light text-center">{{ __('Applications') }}</label>
    </div><br>

    <div class="input-group p-1">
        @if (count($applications) > 0)
            @foreach ($applications as $application)
                <div class="col-sm-12 col-md-12 col-lg-4 col-xl-4">
                    <div class="col-sm-12 col-md-12 col-lg-4 col-xl-4 card mb-3 gx-2 shadow p-2 bg-body-tertiary rounded">
                        <div class="input-group">
                            <?php
                                $applicationchild = Application::where('appparent_id', $application->id)->count();
                            ?>
                            <label class="input-group-text text-success float-left" for="depName">{{ $application->name }}<div class="badge bg-white text-dark float-end">Childs apps {{ $applicationchild }}</div></label>                        
                        </div>
                        <div class="input-group">
                            <a href="{{ route('application.show',[$application->id]) }}" class="btn btn-sm btn-outline-info" style="width: 40px; height: 30px;"><div class="{{ $iconview }}"></div></img></a>
                            <a href="{{ route('application.edit',[$application->id]) }}" class="btn btn-sm btn-outline-success" style="width: 40px; height: 30px;"><div class="{{ $iconedit }}"></div></img></a>
                            <form method="POST" action="{{ route('application.destroy',[$application->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                            @csrf
                            @method ('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit" style="width: 40px; height: 30px;"><div class="{{ $icondelete }}"></div></img></button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <!-- <div colspan="4">{{ __('general.No_Entries_in_Table') }}</div> -->
        @endif
    </div>
</div>
@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('application.mass_destroy') }}';
    </script>

@endsection