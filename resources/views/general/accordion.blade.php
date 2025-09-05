<div class="card shadow p-4 mb-4 border-left-success">
    <div class="h4 p-2 text-success text-center border-bottom border-danger">
    	{{ __('Updates') }}
    </div>
	<div class="accordion" id="accordionExample">
		<div class="accordion-item">
			<h2 class="accordion-header">
			<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTimezone" aria-expanded="true" aria-controls="collapseTimezone">{{ __('Timezone') }}</button>
			</h2>
			<div id="collapseTimezone" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					@include('general.timezone')
				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header">
			<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSiteLogo" aria-expanded="false" aria-controls="collapseSiteLogo">{{ __('Site_Logo') }}</button>
			</h2>
			<div id="collapseSiteLogo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					@include('general.logo')
				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header">
			<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFavicon" aria-expanded="false" aria-controls="collapseFavicon">{{ __('Site_Favicon') }}</button>
			</h2>
			<div id="collapseFavicon" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					@include('general.favicon')
				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header">
			<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLicense" aria-expanded="false" aria-controls="collapseLicense">{{ __('License') }}</button>
			</h2>
			<div id="collapseLicense" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					@include('general.license')
				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header">
			<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCronJob" aria-expanded="false" aria-controls="collapseCronJob">{{ __('CronJob') }}</button>
			</h2>
			<div id="collapseCronJob" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					@include('general.cronjob')
				</div>
			</div>
		</div>
		<div class="accordion-item">
			<h2 class="accordion-header">
			<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUpdates" aria-expanded="false" aria-controls="collapseUpdates">{{ __('Updates') }}</button>
			</h2>
			<div id="collapseUpdates" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					@include('general.updates')
				</div>
			</div>
		</div>
		<div class="accordion-item mb-3">
			<h2 class="accordion-header">
			<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLogs" aria-expanded="false" aria-controls="collapseLogs">{{ __('Logs') }}</button>
			</h2>
			<div id="collapseLogs" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					@include('general.logs')
				</div>
			</div>
		</div>
	</div>
</div>