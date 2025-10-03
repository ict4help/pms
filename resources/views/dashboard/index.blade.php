@extends('layouts.app')

@section('content')

<div class="container-fluid">

  <div class="row p-2">
    <div class="col">
      <div class="row p-2 text-center fs-4">
        {{ __('Invoices Status') }}
      </div><hr>
    </div>
  </div>

  <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
    <x-dashboard.invoice-stat-card :invoices="$invoices" />
  </div>

  <div class="col">
    <div class="row p-2 fs-4">
      {{ __('Projects') }}
    </div><hr>
  </div>

  <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
    <x-dashboard.project-stat-card :projects="$projects" />
  </div>

  <div class="row p-2 mt-2 mb-2 py-3">
    <div class="col">
      <div class="fs-4">
        {{ __('Apps Status') }}
      </div><hr>
    </div>
  </div>

  <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
    @include('dashboard.dashboard_stat-card')
  </div>

  <div class="row p-2 mt-2 mb-2 py-3">
    <div class="col">
      <div class="fs-4">
        {{ __('Charts') }}
      </div><hr>
    </div>
  </div>

  <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
    <x-dashboard.chart/>
  </div>

  <div class="row p-2 mt-2 mb-2 py-3">
    <div class="col">
      <div class="fs-4">
        {{ __('My Apps') }}
      </div><hr>
    </div>
  </div>

  <div class="row p-2 mt-2 mb-2 py-3">
    @foreach($myapps as $myapp)
        <x-dashboard.my-app-card :myapp="$myapp" />
    @endforeach
  </div>

  <div class="col">
    <div class="row p-2 fs-4">
      {{ __('Tasks') }}
    </div><hr>
  </div>

  <div class="row p-2 mt-2 mb-2 py-3">
    <div class="col">
      <div id="calendar"></div>
    </div>
  </div>

</div>

@stop

@section('javascripts')

<!-- Chart Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartApps = new Chart(document.getElementById('myChartApps'), {
    type: 'doughnut',
    data: {
        labels: @json($charts['apps']['labels']),
        datasets: [{ data: @json($charts['apps']['data']), borderWidth: 1 }]
    }
});

/*const chartTasks = new Chart(document.getElementById('myChartTasks'), {
    type: 'bar',
    data: {
        labels: @json($charts['tasks']['labels']),
        datasets: [{ label: 'Year-Month (End Date)', data: @json($charts['tasks']['data']), borderWidth: 1 }]
    }
});*/

const chartTasks = new Chart(document.getElementById('myChartTasks'), {
    type: 'bar',
    data: {
        labels: @json($charts['tasks']['labels']),
        datasets: [{
            label: 'Year-Month (End Date)',
            data: @json($charts['tasks']['data']),
            borderWidth: 1,
            backgroundColor: [
                '#FF6384', // Red
                '#36A2EB', // Blue
                '#FFCE56', // Yellow
                '#4BC0C0', // Teal
                '#9966FF', // Purple
                '#FF9F40', // Orange
                // Add more as needed...
            ]
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

/*const chartTodos = new Chart(document.getElementById('myChartToDo'), {
    type: 'bar',
    data: {
        labels: @json($charts['todos']['labels']),
        datasets: [{ label: 'Year-Month (Due Date)', data: @json($charts['todos']['data']), borderWidth: 1 }]
    }
});*/

const chartTodos = new Chart(document.getElementById('myChartToDo'), {
    type: 'bar',
    data: {
        labels: @json($charts['todos']['labels']),
        datasets: [{
            label: 'Year-Month (Due Date)',
            data: @json($charts['todos']['data']),
            borderWidth: 1,
            backgroundColor: [
                '#FF6384', // Red
                '#36A2EB', // Blue
                '#FFCE56', // Yellow
                '#4BC0C0', // Teal
                '#9966FF', // Purple
                '#FF9F40', // Orange
                // Add more colors depending on number of bars
            ]
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

const chartProjects = new Chart(document.getElementById('myChartProjects'), {
    type: 'pie',
    data: {
        labels: @json($charts['projects']['labels']),
        datasets: [{ data: @json($charts['projects']['data']), borderWidth: 1 }]
    }
});
</script>

<!-- FullCalendar Scripts -->
<script src="{{ asset('public/quickadmin/fullcalendar/lib/jquery.min.js') }}"></script>
<script src="{{ asset('public/quickadmin/fullcalendar/lib/moment.min.js') }}"></script>
<script src="{{ asset('public/quickadmin/fullcalendar/fullcalendar.min.js') }}"></script>

<script>
$(document).ready(function() {
    $('#calendar').fullCalendar({
        weekends: true,
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay'
        },
        editable: false, // set to true if drag/drop is needed
        eventLimit: true,
        events: "{{ route('task.dashboard.events') }}", // dynamic route
        error: function() {
            console.log("Cannot load events from the server.");
        }
    });
});
</script>
@endsection
