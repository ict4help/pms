<!-- Modal -->
<div class="modal fade" id="unitModal" tabindex="-1" aria-labelledby="unitModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="unitModalLabel">{{ __('UNIT | CREATE') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form enctype="multipart/form-data" method="POST" action="{{ route('itemUnit.store') }}">
        @csrf
            
        <div class="text-start">
            <div class="row">
                <!-- <div class="mb-1 form-group"> -->

                <div class="col-sm-6 mb-2">
                    <label class="input-group mb-1" for="unitName">{{ __('Name') }}</label>
                    <input type="text" name="unitname" maxlength="45" id="unitName" class="form-control" aria-label="unitName" required>
                </div>

                <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusUnit">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusUnit" aria-label="statusUnit" required>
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
