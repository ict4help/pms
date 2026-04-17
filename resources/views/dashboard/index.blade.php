@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="fs-4 mt-2">
        {{ __('Invoices Status') }}
    </div><hr>

    <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
        <x-dashboard.invoice-stat-card :invoices="$invoices" />
    </div>

    <div class="fs-4">
        {{ __('Projects by Stage') }}
    </div><hr>

    <div class="row mb-2 justify-content-center">
        <x-dashboard.projectstage-stat-card :projectsByStage="$projectsByStage" />
    </div>

    <div class="fs-4">
        {{ __('Projects Status') }}
    </div><hr>

    <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
        <x-dashboard.project-stat-card :projects="$projects" />
    </div>

    @if(auth()->id() == 1)
        <div class="fs-4">
            {{ __('Apps Status') }}
        </div><hr>
    
        <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
            @include('dashboard.dashboard_stat-card')
        </div>
    @endif    

    <div class="fs-4">
        {{ __('Charts') }}
    </div><hr>

    <div class="row p-2 mt-2 mb-2 py-3 justify-content-center">
        <x-dashboard.chart/>
    </div>

    <div class="fs-4">
        {{ __('My App Permissions') }}
    </div><hr>

    <div class="row p-2 mt-2 mb-2 py-3">
        @foreach($myapps as $myapp)
            <x-dashboard.my-app-card :myapp="$myapp" />
        @endforeach
    </div>

    <div class="fs-4">
        {{ __('Tasks') }}
    </div><hr>

    <div class="row p-2 mt-2 mb-2 py-3">
        <div class="col">
            <div id="calendar">
                
            </div>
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

<!-- Drag/Drop Script for Projects by Stage -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$(function () {

    $(".draggable-item").draggable({
        revert: "invalid",
        helper: "clone",
        start: function (event, ui) {
            ui.helper.width($(this).width());
        },
        stop: function () {
            $(this).removeClass("dragging-card");
        },
        zIndex: 99999
    });

    $(".project-stage").droppable({
        accept: ".draggable-item",
        hoverClass: "drop-hover",
        placeholder: "sortable-placeholder",
        tolerance: "pointer",
        scroll: true,
        scrollSensitivity: 60,
        scrollSpeed: 20,

        drop: function (event, ui) {
            let projectCard = $(ui.draggable);
            let newStage = $(this).data('stage');
            let projectId  = projectCard.data('id');

            // Move card visually
            $(this).append(projectCard);

            // AJAX update
            $.ajax({
                url: "{{ route('dashboard.project.update-stage') }}",
                method: "POST",
                data: {
                    project_id: projectId,
                    stage: newStage,
                    _token: "{{ csrf_token() }}"
                },
                success: function () {
                    console.log("Project moved to stage: " + newStage);

                    // 🔄 Refresh page to update counters
                    setTimeout(() => {
                        location.reload();
                    }, 200);
                }
            });
        }
    });

});
</script>

<style>
    .dragging-card {
        opacity: 0.5;
    }

    .drop-hover {
        background: rgba(0, 150, 255, 0.15) !important;  /* light blue glow */
        border: 2px dashed #0096ff !important;
        transition: 0.2s ease-in-out;
    }

    /* Helper clone styling */
    .ui-draggable-dragging {
        background: #f7f7f7 !important;
        border: 2px solid #ddd;
        opacity: 0.9 !important;
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        border-radius: 8px;
        z-index: 99999 !important;
    }

    /*.project-stage {
        min-height: 200px;
        border: 1px dashed #ccc;
        border-radius: 8px;
        padding: 10px;
        background: #fafafa;
    }*/

    .project-stage {
        min-height: 200px;
        max-height: 360px; /* approx height for 4 cards */
        overflow-y: auto;
        padding-right: 12px; /* prevents scrollbar overlap */
        background: #fafafa;
    }

    /* Scrollbar (optional polish) */
    .project-stage::-webkit-scrollbar {
        width: 6px;
    }
    .project-stage::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.25);
        border-radius: 4px;
    }

    .empty-stage {
        height: 120px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #999;
        font-style: italic;
    }

</style>
@endsection
