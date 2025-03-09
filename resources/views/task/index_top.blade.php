<div class="hstack gap-3 p-2">
	<form enctype="multipart/form-data" method="GET" action="{{ route('task.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Not Started') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-dark" value="{{ __('Not Started') }}"><span class="float-end">{{ $tasks_Not_Started}}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('task.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('In Progress') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-info" value="{{ __('In Progress') }}"><span class="float-end">{{ $tasks_In_Progress }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('task.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Complete') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-success" value="{{ __('Complete') }}"><span class="float-end">{{ $tasks_Complete }}</span>
	</form>
</div><hr>
