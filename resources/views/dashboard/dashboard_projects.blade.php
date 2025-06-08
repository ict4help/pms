<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4 bg-success">
		<?php
			if ($projects - $projectsactive == 0) {				
				$projectsactivecount = 100;
			}else{
				$projectsactivecount = ($projectsactive * 100) / $projects + 5; //we added 5 just to show a small line than nothing if is zero
			}			
			//dd($paid);
		?>
		<form enctype="multipart/form-data" method="GET" action="{{ route('project.indexSelection') }}">
		@csrf
		<input type="text" hidden name="selection" value="{{ __('Active') }}" id="selection" class="form-control">
		<input type="submit" class="btn bg-white text-success" value="{{ __('Active') }}"><span class="float-end">{{ $projectsactive }}/{{ $projects }}</span>
		</form><hr>
		<div class="progress" style="height: 5px;">
			<div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: <?= $projectsactivecount ?>%"></div>
		</div>
	</div>
</div>
<div class="col-sm-12 col-md-4">
	<div class="shadow p-4 mb-4 bg-warning">
		<?php
			if ($projects - $projectsinactive == 0) {				
				$projectsinactivecount = 100;
			}else{
				$projectsinactivecount = ($projectsinactive * 100) / $projects + 5;
			}			
			//dd($paid);
		?>
		<form enctype="multipart/form-data" method="GET" action="{{ route('project.indexSelection') }}">
		@csrf
		<input type="text" hidden name="selection" value="{{ __('Inactive') }}" id="selection" class="form-control">
		<input type="submit" class="btn bg-white text-warning" value="{{ __('Inactive') }}"><span class="float-end">{{ $projectsinactive }}/{{ $projects }}</span>
		</form><hr>
		<div class="progress" style="height: 5px;">
			<div class="progress-bar bg-success" role="progressbar" aria-label="Warning example" style="width: <?= $projectsinactivecount ?>%"></div>
		</div>
	</div>
</div>