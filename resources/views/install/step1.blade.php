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
                        <label class="input-group mb-1" for="dbConnection">{{ __('DB CONNECTION') }}</label>
                        <input type="text" name="db_connection" value="{{ old('db_connection') }}" id="dbConnection" class="form-control" aria-label="dbConnection" placeholder="mysql" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="dbHost">{{ __('DB HOST') }}</label>
                        <input type="text" name="db_host" value="{{ old('db_host') }}" id="dbHost" class="form-control" aria-label="dbHost" placeholder="127.0.0.1" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="dbPort">{{ __('DB PORT') }}</label>
                        <input type="text" name="db_port" value="{{ old('db_port') }}" id="dbPort" class="form-control" aria-label="dbPort" placeholder="3306" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="dbDatabase">{{ __('DB NAME') }}</label>
                        <input type="text" name="db_database" value="{{ old('db_database') }}" id="dbDatabase" class="form-control" aria-label="dbDatabase" required>
                    </div>
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="dbUsername">{{ __('DB USERNAME') }}</label>
                        <input type="text" name="db_username" value="{{ old('db_username') }}" id="dbUsername" class="form-control" aria-label="dbUsername" required>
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