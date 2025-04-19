<!-- <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 col-xxl-6 shadow p-2 rounded" style="height: 650px"> -->
<ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="project-tab" data-bs-toggle="tab" data-bs-target="#project-tab-pane" type="button" role="tab" aria-controls="project-tab-pane" aria-selected="true">Project</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="task-tab" data-bs-toggle="tab" data-bs-target="#task-tab-pane" type="button" role="tab" aria-controls="task-tab-pane" aria-selected="false">Task</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-tab-pane" type="button" role="tab" aria-controls="contact-tab-pane" aria-selected="false">Contact</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer-tab-pane" type="button" role="tab" aria-controls="customer-tab-pane" aria-selected="false">Customer</button>
  </li>
</ul>
<div class="tab-content" id="myTabContent">
  <div class="tab-pane fade show active" id="project-tab-pane" role="tabpanel" aria-labelledby="project-tab" tabindex="0"><div class="text-bg-dark text-light p-2">{{ __('Projects') }}<span class="float-end">{{ $projects }}</span></div>		
			<div class="text-bg-success p-2">Active Projects <span class="float-end">{{ $projectsactive }}</span></div>
			<div class="text-bg-danger p-2">Inactive Projects <span class="float-end">{{ $projectsinactive }}</span></div>
			<div class="card shadow p-3 col-auto">@include('project.project_table')</div></div>
  <div class="tab-pane fade" id="task-tab-pane" role="tabpanel" aria-labelledby="task-tab" tabindex="0"><div class="text-bg-dark text-light p-2">{{ __('Tasks') }}<span class="float-end">{{ $tasks }}</span></div>		
			<div class="text-bg-success p-2">Active Tasks <span class="float-end">{{ $tasksactive }}</span></div>
			<div class="text-bg-danger p-2">Inactive Tasks <span class="float-end">{{ $tasksinactive }}</span></div>
			<div class="card shadow p-3">@include('task.task_table')</div></div>
  <div class="tab-pane fade" id="contact-tab-pane" role="tabpanel" aria-labelledby="contact-tab" tabindex="0"><div class="text-bg-dark text-light p-2">{{ __('Contacts') }}<span class="float-end">{{ $contacts }}</span></div>		
			<div class="text-bg-success p-2">Active Contacts <span class="float-end">{{ $contactsactive }}</span></div>
			<div class="text-bg-danger p-2">Inactive Contacts <span class="float-end">{{ $contactsinactive }}</span></div>
			<div class="card shadow p-3">@include('contact.contact_table')</div></div>
  <div class="tab-pane fade" id="customer-tab-pane" role="tabpanel" aria-labelledby="customer-tab" tabindex="0"><div class="text-bg-dark text-light p-2">{{ __('Customers') }}<span class="float-end">{{ $customers }}</span></div>		
			<div class="text-bg-success p-2">Active Customers <span class="float-end">{{ $customersactive }}</span></div>
			<div class="text-bg-danger p-2">Inactive Customers <span class="float-end">{{ $customersinactive }}</span></div><div class="card shadow p-3">@include('customer.customer_table')</div></div>
</div>