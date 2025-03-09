<div class="hstack gap-3 p-2">
	<form enctype="multipart/form-data" method="GET" action="{{ route('contract.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Active') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-success" value="{{ __('Active') }}"><span class="float-end">{{ $contracts_Active }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('contract.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Inactive') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-danger" value="{{ __('Inactive') }}"><span class="float-end">{{ $contracts_Inactive }}</span>
	</form>
</div><hr>
