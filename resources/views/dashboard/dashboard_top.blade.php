<div class="col-sm-4 col-md-3">
	<div class="card shadow p-4 mb-4 rounded border-left-primary">
		<div>{{ __('Users') }}<span class="float-end">{{ $users }}</span></div><a href="{{route('user.index')}}" class="text-center"><i class="bi bi-people-fill text-center fs-1"></i></a><hr>
		<div class="text-success">Active Users <span class="float-end">{{ $usersactive }}</span></div><hr>
		<div class="text-danger">Inactive Users <span class="float-end">{{ $usersinactive }}</span></div>
		
	</div>
</div>
<div class="col-sm-4 col-md-3">
	<div class="card shadow p-4 mb-4 rounded border-left-primary">
		<div>{{ __('Applications') }}<span class="float-end">{{ $applications }}</span></div><a href="{{route('application.index')}}" class="text-center"><i class="bi bi-app-indicator text-center fs-1"></i></a><hr>			
		<div class="text-success">Active Applications <span class="float-end">{{ $applicationsactive }}</span></div><hr>
		<div class="text-danger">Inactive Applications <span class="float-end">{{ $applicationsinactive }}</span></div>
	</div>
</div>
<div class="col-sm-4 col-md-3">
	<div class="card shadow p-4 mb-4 rounded border-left-primary">
		<div>{{ __('Customers') }}<span class="float-end">{{ $customers }}</span></div><a href="{{route('customer.index')}}" class="text-center"><i class="bi bi-buildings-fill text-center fs-1"></i></a><hr>			
		<div class="text-success">Active Customers <span class="float-end">{{ $customersactive }}</span></div><hr>
		<div class="text-danger">Inactive Customers <span class="float-end">{{ $customersinactive }}</span></div>
	</div>
</div>
<div class="col-sm-4 col-md-3">
	<div class="card shadow p-4 mb-4 rounded border-left-primary">
		<div>{{ __('Contacts') }}<span class="float-end">{{ $contacts }}</span></div><a href="{{route('contact.index')}}" class="text-center"><i class="bi bi-person-lines-fill text-center fs-1"></i></a><hr>			
		<div class="text-success">Active Contacts <span class="float-end">{{ $contactsactive }}</span></div><hr>
		<div class="text-danger">Inactive Contacts <span class="float-end">{{ $contactsinactive }}</span></div>
	</div>
</div>
<div class="col-sm-4 col-md-3">
	<div class="card shadow p-4 mb-4 rounded border-left-primary">
		<div>{{ __('Countries') }}<span class="float-end">{{ $countries }}</span></div><a href="{{route('country.index')}}" class="text-center"><i class="bi bi-flag-fill text-center fs-1"></i></a><hr>			
		<div class="text-success">Active Countries <span class="float-end">{{ $countriesactive }}</span></div><hr>
		<div class="text-danger">Inactive Countries <span class="float-end">{{ $countriesinactive }}</span></div>
	</div>
</div>
<div class="col-sm-4 col-md-3">	
	<div class="card shadow p-4 mb-4 rounded border-left-primary">
		<div>{{ __('Taxes') }}<span class="float-end">{{ $taxes }}</span></div><a href="{{route('tax.index')}}" class="text-center"><i class="bi bi-receipt text-center fs-1"></i></a><hr>			
		<div class="text-success">Active Taxes <span class="float-end">{{ $taxesactive }}</span></div><hr>
		<div class="text-danger">Inactive Taxes <span class="float-end">{{ $taxesinactive }}</span></div>
	</div>
</div>
<div class="col-sm-4 col-md-3">	
	<div class="card shadow p-4 mb-4 rounded border-left-primary">
		<div>{{ __('Projects') }}<span class="float-end">{{ $projects }}</span></div><a href="{{route('project.index')}}" class="text-center"><i class="bi bi-receipt text-center fs-1"></i></a><hr>			
		<div class="text-success">Active Projects <span class="float-end">{{ $projectsactive }}</span></div><hr>
		<div class="text-danger">Inactive Projects <span class="float-end">{{ $projectsinactive }}</span></div>
	</div>
</div>
<div class="col-sm-4 col-md-3">	
	<div class="card shadow p-4 mb-4 rounded border-left-primary">
		<div>{{ __('ToDo') }}<span class="float-end">{{ $todos }}</span></div><a href="{{route('todo.index')}}" class="text-center"><i class="bi bi-receipt text-center fs-1"></i></a><hr>			
		<div class="text-success">Active ToDo <span class="float-end">{{ $todosactive }}</span></div><hr>
		<div class="text-danger">Inactive ToDo <span class="float-end">{{ $todosinactive }}</span></div>
	</div>
</div>