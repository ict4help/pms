<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Profile') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Update your profile here') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <!-- <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" /> -->
            <label class="input-group-text text-success" for="userName">{{ __('Name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control" aria-label="userName" disabled="true">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <!-- <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" /> -->
            <label class="input-group-text text-success" for="userEmail">{{ __('Email') }}</label>
            <input type="text" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control" aria-label="userEmail" disabled="true">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Email_Verification_Text') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Email_Verification_Resend_Text') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('Email_Verification_Send_Text') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- <div>
            <x-input-label for="userstatus" :value="__('User_Status')" />
            <x-text-input id="userstatus" class="block mt-1 w-full" type="text" name="userstatus" :value="old('userstatus', $user->userstatus)" disabled="true" required autofocus autocomplete="userstatus" />
            <x-input-error :messages="$errors->get('userstatus')" class="mt-2" />
        </div> -->

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <label class="input-group-text text-success" for="userStatus">{{ __('Status') }}</label>
            <input type="text" name="userstatus" id="userstatus" value="{{ $user->status }}" class="form-control" aria-label="userStatus" disabled>

            <label class="input-group-text text-success" for="roleId">{{ __('Role') }}</label>
            <input type="text" name="roleid" id="roleid" value="{!! $user->userRole['rolename'] ?? ''!!}" class="form-control" aria-label="roleId" disabled>
            <x-input-error :messages="$errors->roleId->get('roleid')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <!-- <x-primary-button>{{ __('Save') }}</x-primary-button> -->
            <!-- <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Save') }}"> -->
            <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-danger">Cancel</a>

            <!-- @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved') }}</p>
            @endif -->
        </div>
    </form>
</section>
