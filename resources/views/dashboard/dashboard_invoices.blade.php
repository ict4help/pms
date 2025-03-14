<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<a href="{{route('invoice.index')}}" class="text-warning">{{ __('Unpaid') }}<span class="float-end">{{ $invoicesunpaid }}</span></a><hr>
		<?php
		use App\Models\Invoice;
		$invoicespaidcount = Invoice::where('status', 'Unpaid')->orderBy('id', 'desc')->count();
		$paid = 100 - $invoicespaidcount;
		//dd($paid);
		?>
		<div class="progress" style="height: 5px;">
			<div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: <?= $paid ?>%"></div>
		</div>
	</div>
</div>
<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<a href="{{route('invoice.index')}}" class="text-success">{{ __('Paid') }}<span class="float-end">{{ $invoicespaid }}</span></a><hr>
		<?php
		$invoicescount = Invoice::orderBy('id', 'desc')->count();
		$invoicespaidcount = Invoice::where('status', 'Paid')->orderBy('id', 'desc')->count();
		$paid = $invoicescount - $invoicespaidcount;
		//dd($paid);
		?>
		<div class="progress" style="height: 5px;">
			<div class="progress-bar bg-success" role="progressbar" aria-label="Success example" style="width: <?= $paid ?>%"></div>
		</div>
	</div>
</div>
<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<a href="{{route('invoice.index')}}" class="text-danger">{{ __('Overdue') }}<span class="float-end">{{ $invoicesoverdue }}</span></a><hr>
		<?php
		$invoicespaidcount = Invoice::where('status', 'Overdue')->orderBy('id', 'desc')->count();
		$paid = 100 - $invoicespaidcount;
		//dd($paid);
		?>
		<div class="progress" style="height: 5px;">
			<div class="progress-bar bg-danger" role="progressbar" aria-label="Danger example" style="width: <?= $paid ?>%"></div>
		</div>
	</div>
</div>