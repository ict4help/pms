<div class="hstack gap-3 p-2">
	<!-- <a href="{{ route('project.indexSelection') }}" id="{{ __('Not Started') }}" value="{{ __('Not Started') }}">{{ __('Not Started') }}</a><span class="float-end">{{ $projects_Not_Started }}</span> -->
	<!-- <button href="{{ route('project.indexSelection') }}" id="{{ __('Not Started') }}" value="{{ __('Not Started') }}">{{ __('Not Started') }}</a><span class="float-end">{{ $projects_Not_Started }}</span> -->
	<form enctype="multipart/form-data" method="GET" action="{{ route('project.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('Not Started') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-dark" value="{{ __('Not Started') }}"><span class="float-end">{{ $projects_Not_Started }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('project.indexSelection') }}">
		@csrf
	<!-- <a href="" class="text-info">{{ __('In Progress') }}</a><span class="float-end">{{ $projects_In_Progress }}</span> -->
	<input type="text" hidden name="selection" value="{{ __('In Progress') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-info" value="{{ __('In Progress') }}"><span class="float-end">{{ $projects_In_Progress }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('project.indexSelection') }}">
		@csrf
	<!-- <a href="" class="text-warning">{{ __('On Hold') }}</a><span class="float-end">{{ $projects_On_Hold }}</span> -->
	<input type="text" hidden name="selection" value="{{ __('On Hold') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-warning" value="{{ __('On Hold') }}"><span class="float-end">{{ $projects_On_Hold }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('project.indexSelection') }}">
		@csrf
	<!-- <a href="" class="text-danger">{{ __('Cancelled') }}</a><span class="float-end">{{ $projects_Cancelled }}</span> -->
	<input type="text" hidden name="selection" value="{{ __('Cancelled') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-danger" value="{{ __('Cancelled') }}"><span class="float-end">{{ $projects_Cancelled }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('project.indexSelection') }}">
		@csrf
	<!-- <a href="" class="text-success">{{ __('Finished') }}</a><span class="float-end">{{ $projects_Finished }}</span> -->
	<input type="text" hidden name="selection" value="{{ __('Finished') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-success" value="{{ __('Finished') }}"><span class="float-end">{{ $projects_Finished }}</span>
	</form>
</div><hr>
