<!-- Modal -->
<div class="modal fade" id="groupModal" tabindex="-1" aria-labelledby="groupModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="groupModalLabel">{{ __('GROUP | CREATE') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form enctype="multipart/form-data" method="POST" action="{{ route('itemGroup.store') }}">
        @csrf
            
        <div class="text-start">
            <div class="row">
                <!-- <div class="mb-1 form-group"> -->

                <div class="col-sm-6 mb-2">
                    <label class="input-group mb-1" for="groupName">{{ __('Name') }}</label>
                    <input type="text" name="group_name" maxlength="45" id="groupName" class="form-control" aria-label="groupName" required>
                </div>

                <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusGroup">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusGroup" aria-label="statusGroup" required>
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
