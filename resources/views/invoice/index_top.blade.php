<div class="hstack gap-3 p-2">
	<form enctype="multipart/form-data" method="GET" action="{{ route('invoice.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Draft') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-dark" value="{{ __('Draft') }}"><span class="float-end">{{ $invoices_Draft }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('invoice.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Overdue') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-info" value="{{ __('Overdue') }}"><span class="float-end">{{ $invoices_Overdue }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('invoice.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Unpaid') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-warning" value="{{ __('Unpaid') }}"><span class="float-end">{{ $invoices_Unpaid }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('invoice.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Paid') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-danger" value="{{ __('Paid') }}"><span class="float-end">{{ $invoices_Paid }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('invoice.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Cancelled') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-success" value="{{ __('Cancelled') }}"><span class="float-end">{{ $invoices_Cancelled }}</span>
	</form>
</div><hr>
