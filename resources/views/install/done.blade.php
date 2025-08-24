<div class="container">
    <div class="card shadow-lg p-4">
        <div class="card-header">
            <h3 class="text-center">{{ __('INSTALLATION COMPLETE') }}</h3>
        </div>
        <div class="card-body">
            <div class="row p-4">
                <div class="col-sm-12 mb-4">
                    {{ __('Your database is now set up and ready.') }}
                    <p><a href="{{ url('/') }}">{{ __('Go to home') }}</a></p>
                </div>
            </div>
        </div>
    </div>
</div>