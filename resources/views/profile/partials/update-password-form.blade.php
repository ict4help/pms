<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Update your passowrd here') }}
        </p>
    </header>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <!-- <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" /> -->
            <label class="input-group-text text-success" for="update_password_current_password">{{ __('Current Password') }}</label>
            <input type="password" name="current_password" id="update_password_current_password" class="form-control" required="true">
            <x-input-error :messages="$errors->update_password_current_password->get('current_password')" class="mt-2" />
        </div>

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <!-- <x-input-label for="update_password_password" :value="__('New_Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" /> -->
            <label class="input-group-text text-success" for="update_password_password">{{ __('New Password') }}</label>
            <input type="password" name="password" id="update_password_password" class="form-control" aria-label="update_password_password" required="true">
            <x-input-error :messages="$errors->update_password_password->get('password')" class="mt-2" />
        </div>

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <!-- <x-input-label for="update_password_password_confirmation" :value="__('Confirm_Password')" />
            <x-text-input type="password" id="update_password_password_confirmation" name="password_confirmation" class="mt-1 block w-full" autocomplete="new-password" /> -->
            <label class="input-group-text text-success" for="update_password_password_confirmation">{{ __('Confirm Password') }}</label>
            <input type="password" name="password_confirmation" id="update_password_password_confirmation" class="form-control" aria-label="update_password_password_confirmation" required="true">
            <x-input-error :messages="$errors->update_password_password_confirmation->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <!-- <x-primary-button>{{ __('Save') }}</x-primary-button> -->
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Save') }}">
            <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-danger">Cancel</a>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved') }}</p>
            @endif
        </div>
    </form>
</section>
