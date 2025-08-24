<div class="container">
    <form enctype="multipart/form-data" method="POST" action="{{ route('install.saveStep1') }}">
        @csrf
        <div class="card shadow-lg p-4">
            <div class="card-header">
                <h3 class="text-center">{{ __('WELCOME INSTALLATION') }}</h3>
            </div>
            <div class="card-body">
                <div class="row p-4">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="dbHost">{{ __('DB HOST') }}</label>
                        <input type="text" name="db_host" id="dbHost" class="form-control" aria-label="dbHost" placeholder="127.0.0.1" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="dbDatabase">{{ __('DB NAME') }}</label>
                        <input type="text" name="db_database" id="dbDatabase" class="form-control" aria-label="dbDatabase" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="dbUsername">{{ __('DB USERNAME') }}</label>
                        <input type="text" name="db_username" id="dbUsername" class="form-control" aria-label="dbUsername" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="dbPassword">{{ __('DB PASSWORD') }}</label>
                        <input type="text" name="db_password" id="dbPassword" class="form-control" aria-label="dbPassword" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <button type="submit" class="btn btn-sm btn-outline-success" style="width: 100%">{{ __('Continue') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>