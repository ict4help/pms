<div class="container">
    <form enctype="multipart/form-data" method="POST" action="{{ route('install.runMigration') }}">
        @csrf
        @if(session('error'))
            <p style="color:red;">{{ session('error') }}</p>
        @endif
        <div class="card shadow-lg p-4">
            <div class="card-header">
                <h3 class="text-center">{{ __('RUN MIGRATIONS') }}</h3>
            </div>
            <div class="card-body">
                <div class="row p-4">
                    <div class="col-sm-12 mb-4">
                        <button type="submit" class="btn btn-sm btn-outline-success" style="width: 100%">{{ __('RUN MIGRATIONS') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>