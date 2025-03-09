<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<a href="{{route('invoice.index')}}" class="text-warning">{{ __('Unpaid') }}<span class="float-end">{{ $invoicesunpaid }}</span></a><hr>	
	</div>
</div>
<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<a href="{{route('invoice.index')}}" class="text-success">{{ __('Paid') }}<span class="float-end">{{ $invoicespaid }}</span></a><hr>
	</div>
</div>
<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<a href="{{route('invoice.index')}}" class="text-danger">{{ __('Overdue') }}<span class="float-end">{{ $invoicesoverdue }}</span></a><hr>	
	</div>
</div>