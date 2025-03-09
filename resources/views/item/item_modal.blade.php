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
                    <input type="text" name="group_name" id="groupName" class="form-control" aria-label="groupName">
                </div>

                <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusGroup">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusGroup" aria-label="statusGroup" required="true">
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            </div>
        </div><!-- <hr> -->

                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
                <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
                <!-- <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">Cancel</a> -->

        </form>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
    </div>
  </div>
</div>
