<!-- Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="locationModalLabel">{{ __('LOCATION | CREATE') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form enctype="multipart/form-data" method="POST" action="{{ route('itemLocation.store') }}">
        @csrf
            
        <div class="text-start">
            <div class="row">
                <!-- <div class="mb-1 form-group"> -->

                <div class="col-sm-6 mb-2">
                    <label class="input-group mb-1" for="itemLocationName">{{ __('Name') }}</label>
                    <input type="text" name="itemlocation_name" maxlength="45" id="itemLocationName" class="form-control" aria-label="itemLocationName" required>
                </div>

                <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusLocation">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusLocation" aria-label="statusLocation" required>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            </div>
        </div>
                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
        </form>
      </div>
    </div>
  </div>
</div>
