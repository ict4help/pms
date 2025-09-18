<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 text-center">
            {{ __('Update Profile') }}
        </h2>

        <p class="text-sm text-gray-600 text-center">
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
            <label class="input-group-text text-success" for="userName">{{ __('Name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control" aria-label="userName">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <label class="input-group-text text-success" for="userUserName">{{ __('UserName') }}</label>
            <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" class="form-control" aria-label="userUserName">
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <label class="input-group-text text-success" for="userEmail">{{ __('Email') }}</label>
            <input type="text" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control" aria-label="userEmail">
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

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <label class="input-group-text text-success" for="userStatus">{{ __('Status') }}</label>
            <input type="text" name="userstatus" id="userstatus" value="{{ $user->status }}" class="form-control" aria-label="userStatus" disabled>

            <label class="input-group-text text-success" for="roleId">{{ __('Role') }}</label>
            <input type="text" name="roleid" id="roleid" value="{!! $user->userRole['rolename'] ?? ''!!}" class="form-control" aria-label="roleId" disabled>
            <x-input-error :messages="$errors->roleId->get('roleid')" class="mt-2" />
        </div>

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <label class="input-group-text text-success" for="teamID">{{ __('Team') }}</label>
            <input type="text" name="team_id" id="teamID" value="{{ old('team_id', $user->userTeam['teamname']) }}" class="form-control" aria-label="teamID">
            <x-input-error class="mt-2" :messages="$errors->get('team_id')" />
        </div>

        <div class="flex items-center gap-4">
            <!-- <x-primary-button>{{ __('Save') }}</x-primary-button> -->
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Save') }}">
            <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-danger">Cancel</a>
        </div>
    </form>
</section>
