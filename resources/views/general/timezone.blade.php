<div id="timezone" class="generals-panel">
    <div class="card">
        <div class="card-header">{{ __('Timezone') }} | {{ __('Setting') }}</div>
        <div class="card-body">
            <form enctype="multipart/form-data" method="POST" action="{{ route('general.update', $general->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="timeZone" class="form-label">{{ __('Select') }}</label>                                
                    <div class="input-group">
                        <select class="form-select" name="timezone" id="vendorID" aria-label="vendorID" required>
                            <option value="" disabled {{ !$general->timezone ? 'selected' : '' }}>{{ __('Select') }}</option>
                            @foreach($timezones as $timezone1) <option value="{{ $timezone1->zone }}" {{ $general->timezone == $timezone1->zone ? 'selected' : '' }}>{{ $timezone1->zone }}</option>@endforeach
                        </select>
                        <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>