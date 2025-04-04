<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<?php
			use App\Models\Invoice;
			$invoicescount = Invoice::orderBy('id', 'desc')->count();
			$invoicesunpaidcount = Invoice::where('status', 'Unpaid')->orderBy('id', 'desc')->count();
			if ($invoicescount - $invoicesunpaidcount == 0) {				
				$paid = 100;
			}else{
				$paid = ($invoicesunpaidcount * 100) / $invoicescount + 5; //we added 5 just to show a small line if is zero
			}			
			//dd($paid);
		?>
		<a href="{{route('invoice.index')}}" class="text-warning">{{ __('Unpaid') }}<span class="float-end">{{ $invoicesunpaid }}/{{ $invoicescount }}</span></a><hr>
		<div class="progress" style="height: 5px;">
			<div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: <?= $paid ?>%"></div>
		</div>
	</div>
</div>
<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<?php
			$invoicescount = Invoice::orderBy('id', 'desc')->count();
			$invoicespaidcount = Invoice::where('status', 'Paid')->orderBy('id', 'desc')->count();
			if ($invoicescount - $invoicespaidcount == 0) {				
				$paid = 100;
			}else{
				$paid = ($invoicespaidcount * 100) / $invoicescount + 5;
			}			
			//dd($paid);
		?>
		<a href="{{route('invoice.index')}}" class="text-success">{{ __('Paid') }}<span class="float-end">{{ $invoicespaid }}/{{ $invoicescount }}</span></a><hr>
		<div class="progress" style="height: 5px;">
			<div class="progress-bar bg-success" role="progressbar" aria-label="Success example" style="width: <?= $paid ?>%"></div>
		</div>
	</div>
</div>
<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4">
		<?php
			$invoicescount = Invoice::orderBy('id', 'desc')->count();
			$invoicespaidcount = Invoice::where('status', 'Overdue')->orderBy('id', 'desc')->count();
			if ($invoicescount - $invoicespaidcount == 0) {				
				$paid = 100;
			}else{
				$paid = ($invoicespaidcount * 100) / $invoicescount + 5;
			}			
			//dd($paid);
		?>
		<a href="{{route('invoice.index')}}" class="text-danger">{{ __('Overdue') }}<span class="float-end">{{ $invoicesoverdue }}/{{ $invoicescount }}</span></a><hr>
		<div class="progress" style="height: 5px;">
			<div class="progress-bar bg-danger" role="progressbar" aria-label="Danger example" style="width: <?= $paid ?>%"></div>
		</div>
	</div>
</div>