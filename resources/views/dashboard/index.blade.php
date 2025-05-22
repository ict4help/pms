@extends('layouts.app')

@section('content')

<!-- <title>{{ __('Dashboard | View') }}</title> -->

<div class="container-fluid">

	<div class="row p-2">

		<div class="col">
			<div class="row p-2 text-center fs-4">
				{{ __('Invoices Status') }}
			</div><hr>
		</div>

    <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
        @include('dashboard.dashboard_invoices')
    </div>

    <div class="row p-2 mt-2 mb-2 py-3">
      <div class="col">
        <div class="text-left fs-4">
          {{ __('Apps Status') }}
        </div><hr>
      </div>
    </div>

    <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
        @include('dashboard.dashboard_top')
    </div>

    <div class="row p-2 mt-2 mb-2 py-3">
      <div class="col">
        <div class="text-left fs-4">
          {{ __('Charts') }}
        </div><hr>
      </div>
    </div>

    <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
        @include('dashboard.dashboard_charts')
    </div>

    <div class="row p-2 mt-2 mb-2 py-3">
      <div class="col">
        <div class="text-left fs-4">
          {{ __('My Apps') }}
        </div><hr>
      </div>
    </div>

    <div class="row p-2 mt-2 mb-2 py-3">
        @include('dashboard.dashboard_myapps')
    </div>

    <div class="col">
      <div class="row p-2 text-left fs-4">
        {{ __('Tasks') }}
      </div><hr>
    </div>

		<div class="row p-2 mt-2 mb-2 py-3">
			<div class="col">
				<!-- <div class="border shadow p-2"> -->
					<div id="calendar"></div>
				<!-- </div> -->
			</div>
		</div>

    <div class="col">
      <div class="row p-2 text-left fs-4">
        {{ __('Projects') }}
      </div><hr>
    </div>

		<div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
			<div class="col">
			<!-- <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 col-xxl-6 shadow p-2"> -->
			<!-- <div class="border shadow p-2"> -->
				@include('dashboard.dashboard_table')
			<!-- </div> -->
		</div>

</div>

@stop

@section('javascript')

<!-- Charts -->
<script type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script type="text/javascript">
const ctx = document.getElementById('myChartApps');
      var labels =  {{ Js::from($appslabels) }};
      var apps =  {{ Js::from($appsdata) }};

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [{
        label: '# Apps',
        data: apps,
        borderWidth: 1
      }]
    },
    options: {
      /*scales: {
        y: {
          beginAtZero: true
        }
      }*/
    }
  });
</script>

<script type="text/javascript">
const ctx1 = document.getElementById('myChartTasks');
      var labels =  {{ Js::from($taskslabels) }};
      var tasks =  {{ Js::from($tasksdata) }};

  new Chart(ctx1, {
    type: 'bar',
    data: {
      labels: labels,
      //labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' ],
      datasets: [{
        label: 'Year-Month based on "End Date"',
        data: tasks,
        borderWidth: 1
      }]
    },
    options: {
      /*scales: {
        y: {
          beginAtZero: true
        }
      }*/
    }
  });
</script>

<script type="text/javascript">
const ctx2 = document.getElementById('myChartToDo');
      var labels =  {{ Js::from($todoslabels) }};
      var todos =  {{ Js::from($todosdata) }};

  new Chart(ctx2, {
    type: 'bar',
    data: {
      labels: labels,
      //labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' ],
      datasets: [{
        label: 'Year-Month based on "Due Date"',
        data: todos,
        borderWidth: 1
      }]
    },
    options: {
      /*scales: {
        y: {
          beginAtZero: true
        }
      }*/
    }
  });
</script>

<script type="text/javascript">
const ctx3 = document.getElementById('myChartProjets');
      var labels =  {{ Js::from($projectslabels) }};
      var projects =  {{ Js::from($projectsdata) }};

  new Chart(ctx3, {
    type: 'pie',
    data: {
      labels: labels,
      datasets: [{
        label: '# Projects',
        data: projects,
        borderWidth: 1
      }]
    },
    options: {
      /*scales: {
        y: {
          beginAtZero: true
        }
      }*/
    }
  });
</script>

<!-- Calendar -->
<script src="{{ url('quickadmin/fullcalendar') }}/lib/jquery.min.js"></script>
<script src="{{ url('quickadmin/fullcalendar') }}/lib/moment.min.js"></script>
<script src="{{ url('quickadmin/fullcalendar') }}/fullcalendar.js"></script>
<script src="{{ url('quickadmin/fullcalendar') }}/fullcalendar.min.js"></script>

<script type="text/javascript">
  $(document).ready(function() {
    
    var base_url = '{{ url('/') }}';

    $('#calendar').fullCalendar({
      weekends: true,
      header: {
        left: 'prev,next,today',
        center: 'title',
        right: 'month,agendaWeek,agendaDay'
      },
      editable: true,
      eventLimit: true, // allow "more" link when too many attendances
      events: {
        url: base_url + '/task_dashboard',
        error: function() {
          //alert("cannot load json");
        }
      }
    });
  });
</script>

@stop