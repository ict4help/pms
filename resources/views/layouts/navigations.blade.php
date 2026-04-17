<div class="fixed-top">
<nav class="navbar sticky-top border shadow" style="background-color: #3F4E5E">
  <div class="container-fluid">
      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-nav" aria-controls="sidebar-nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        <!-- <h4><a href="#" data-bs-target="#sidebar-nav" data-bs-toggle="collapse" class="p-2 text-decoration-none align-middle"><i class="bi bi-list bi-lg py-2 p-1"></i>Menu</a></h4> -->
      </button>
      <a href="{{ url('/dashboard') }}"><x-application-logo-navigation/></a>
      
      <!-- <div class="text-light p-3">
        <h3>
            <div class="text-center">
                <a href="{{ url('/dashboard') }}">
                    <app_name_text>Allinside [PMS]</app_name_text>
                </a>
            </div>
        </h3>
      </div> -->
      <div class="bg-light">
        @php
            $todooverdue = include resource_path('views/todo/variable.php');
        @endphp
        @if($todooverdue > 0)
        <a href="{{route('todo.index')}}" type="button" class="btn position-relative" style="width: 20px; height: 20px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="ToDo Overdue"><i class="bi bi-check2-square top-0 position-absolute"></i><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="width: 15px; height: 15px;">{{ $todooverdue }}</span></a>
        @else
        <a href="{{route('todo.index')}}" type="button" class="btn position-relative" style="width: 20px; height: 20px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="ToDo Overdue"><i class="bi bi-check2-square top-0 position-absolute"></i></a>
        @endif
         @php
            $taskdateoverdue = include resource_path('views/task/variable.php');
        @endphp
        @if($taskdateoverdue > 0)
        <a href="{{route('task.index')}}" type="button" class="btn position-relative" style="width: 20px; height: 20px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Tasks Overdue"><i class="bi bi-list-task top-0 position-absolute"></i><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="width: 15px; height: 15px;">{{ $taskdateoverdue }}</span></a>
        @else
        <a href="{{route('task.index')}}" type="button" class="btn position-relative" style="width: 20px; height: 20px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Tasks Overdue"><i class="bi bi-list-task top-0 position-absolute"></i></a>
        @endif
        @php
            $invoicedateoverdue = include resource_path('views/invoice/variable.php');
        @endphp
        @if($invoicedateoverdue > 0)
        <a href="{{route('invoice.index')}}" type="button" class="btn position-relative" style="width: 20px; height: 20px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Invoice Overdue"><i class="bi bi-receipt-cutoff top-0 position-absolute"></i><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="width: 15px; height: 15px;">{{ $invoicedateoverdue }}</span></a>
        @else
        <a href="{{route('invoice.index')}}" type="button" class="btn position-relative" style="width: 20px; height: 20px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Invoice Overdue"><i class="bi bi-receipt-cutoff top-0 position-absolute"></i></a>
        @endif
        @php
            $projectdateoverdue = include resource_path('views/project/variable.php');
        @endphp
        @if($projectdateoverdue > 0)
        <a href="{{route('project.index')}}" type="button" class="btn position-relative" style="width: 20px; height: 20px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Project Overdue"><i class="bi bi-cast top-0 position-absolute"></i><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="width: 15px; height: 15px;">{{ $projectdateoverdue }}</span></a>
        @else
        <a href="{{route('project.index')}}" type="button" class="btn position-relative" style="width: 20px; height: 20px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Project Overdue"><i class="bi bi-cast top-0 position-absolute"></i></a>
        @endif
        <span class="dropdown">
          <button class="btn btn-md text-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <img src="" class="px-2"></img>{{ Auth::user()->username }}
          </button>
          <ul class="dropdown-menu" style="width: 5rem;">
            <li><a class="dropdown-item text-left text-secondary" href="{{ route('profile.edit') }}">Profile</a></li>
            <li><hr class="dropdown-divider" style="width: 5rem;"></li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
              <a class="dropdown-item text-left text-secondary" href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Log Out</a>
            </form>
          </ul>
        </span>
      </div>
  </div>
</nav>
</div>