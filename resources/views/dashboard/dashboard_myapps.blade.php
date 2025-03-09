<?php
	use App\Models\Application;
?>
@foreach($myapps as $myapp)
	
		<div class="col-sm-4">
			<div class="card shadow p-4 mb-4 rounded border-left-primary">
			<!-- <div class="card bg-info opacity-100 shadow p-4 mb-4 rounded border-left-primary"> -->
				<?php
					$appname = Application::where('id', $myapp->app_id)->value('name');
					$approute = Application::where('id', $myapp->app_id)->value('approute');
					$appicon = Application::where('id', $myapp->app_id)->value('appicon');
					//dd($appicon);
				?>
				@if ($approute)
				<div>{{ $appname }}<span class="float-end">Write: {{ $myapp->app_write }} | Read: {{ $myapp->app_read }}</span></div><hr><a href="{{route($approute)}}" class="text-center"><i class="{{$appicon}} text-center fs-1"></i></a>
				@else
				<div>{{ $appname }}<span class="float-end">Write: {{ $myapp->app_write }} | Read: {{ $myapp->app_read }}</span></div><hr><i class="{{$appicon}} text-center fs-1"></i></a>
				@endif
			</div>
		</div>
	
@endforeach