<?php

namespace App\Services;

use App\Models\{Invoice, User, Application, Customer, Country, Tax, Project, Task, Contact, ToDo, Permission};
use App\Services\IconService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    private function getEntityStats($model, string $title, string $route, string $icon, string $statusField = 'status'): array
    {
        $total = $model::count();
        $active = $model::where($statusField, 'Active')->count();
        $inactive = $model::where($statusField, 'Inactive')->count();

        return [
            'title' => $title,
            'active'   => $active,
            'inactive' => $inactive,
            'total' => $total,
            'statuses' => [
                [
                    'label' => 'Active',
                    'count' => $active,
                    'percentage' => $total > 0 ? round(($active / $total) * 100, 2) : 0,
                    'color' => 'success',
                ],
                [
                    'label' => 'Inactive',
                    'count' => $inactive,
                    'percentage' => $total > 0 ? round(($inactive / $total) * 100, 2) : 0,
                    'color' => 'danger',
                ],
            ],
            'route' => $route,
            'icon'  => $icon,
        ];
    }

    private function getInvoiceStats()
    {
        $total = Invoice::count();
        $unpaid = Invoice::where('status', 'Unpaid')->where('assigned_to', auth()->id())->count();
        $paid = Invoice::where('status', 'Paid')->where('assigned_to', auth()->id())->count();
        $overdue = Invoice::where('status', 'Overdue')->where('assigned_to', auth()->id())->count();

        return [
            'title' => 'Invoices',
            'total' => $total,
            'statuses' => [
                [
                    'label' => 'Paid',
                    'count' => $paid,
                    'percentage' => $total > 0 ? max(5, ($paid / $total) * 100) : 0,
                    'color' => 'success',
                    'preogressbarcolor' => 'danger',
                ],
                [
                    'label' => 'Unpaid',
                    'count' => $unpaid,
                    'percentage' => $total > 0 ? max(5, ($unpaid / $total) * 100) : 0,
                    'color' => 'danger',
                    'preogressbarcolor' => 'warning',
                ],                
                [
                    'label' => 'Overdue',
                    'count' => $overdue,
                    'percentage' => $total > 0 ? max(5, ($overdue / $total) * 100) : 0,
                    'color' => 'warning',
                    'preogressbarcolor' => 'success',
                ],
            ],
            'route' => 'invoice.index',
            'icon' => 'bi-receipt',
        ];
    }

    private function getProjectStats()
    {
        $total = Project::count();
        $active = Project::where('status', 'Active')->where('assigned_to', auth()->id())->count();
        $inactive = Project::where('status', 'Inactive')->where('assigned_to', auth()->id())->count();

        return [
            'title' => 'Projects',
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'percentages' => [
                'active' => $total > 0 ? max(5, ($active / $total) * 100) : 0,
                'inactive' => $total > 0 ? max(5, ($inactive / $total) * 100) : 0,
            ],
            'statuses' => [
                [
                    'label' => 'Active',
                    'count' => $active,
                    'percentage' => $total > 0 ? max(5, ($active / $total) * 100) : 0,
                    'color' => 'success',
                ],
                [
                    'label' => 'Inactive',
                    'count' => $inactive,
                    'percentage' => $total > 0 ? max(5, ($inactive / $total) * 100) : 0,
                    'color' => 'warning',
                ],
            ],
            'route' => 'project.indexSelection',
            'icon' => 'bi-kanban',
        ];
    }

    /**
     * Get the current user's apps with permissions.
     */
    public function getMyApps()
    {
        return \App\Models\Permission::where('user_id', Auth::id())
            ->with(['application:id,name,approute,appicon']) // relationship must exist in Permission model
            ->get()
            // ->filter(fn($perm) => $perm->application) // remove orphans - uncomment this if exist ids in Permission table under app_id but not in Application ID, then clean the IDs and comment back the line - this happen when the Application IDs change manually by mistake
            ->map(function ($perm) {
                return (object) [
                    'name'      => $perm->application->name,
                    'approute'  => $perm->application->approute,
                    'appicon'   => $perm->application->appicon,
                    'app_write' => $perm->app_write,
                    'app_read'  => $perm->app_read,
                ];
            });
    }

    public function getChartData()
    {
        // Applications chart
        $appsChart = Application::where('status', 'Enabled')->select(DB::raw("COUNT(*) as count"), DB::raw('name'))->groupBy('name')->pluck('count', 'name');

        // Tasks chart
        $currentYear = date('Y');
        $lastYear = $currentYear - 1; // Filter for last year and current year
        $tasksChart = Task::where('status', 'Active')->where('assigned_to', auth()->id())->orWhere('created_by', auth()->id())->whereYear('end_date', '>=', $lastYear)->select(DB::raw("COUNT(*) as count"), DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d') as day"))->groupBy('id')->pluck('count', 'day');

        // ToDo chart
        $todosChart = ToDo::where('status', 'Active')->where('created_by', auth()->id())->whereYear('duedate', '>=', $lastYear)->select(DB::raw("COUNT(*) as count"), DB::raw("DATE_FORMAT(duedate, '%Y-%m-%d') as day"))->groupBy('id')->pluck('count', 'day');

        // Projects chart
        $projectsChart = Project::where('status', 'Active')->where('assigned_to', auth()->id())->orWhere('created_by', auth()->id())->select(DB::raw("COUNT(*) as count"), DB::raw('name'))->groupBy('name')->pluck('count', 'name');

        // dd($appsChart);
        
        return [
            'apps' => [
                'labels' => $appsChart->keys(),
                'data' => $appsChart->values(),
            ],
            'tasks' => [
                'labels' => $tasksChart->keys(),
                'data' => $tasksChart->values(),
            ],
            'todos' => [
                'labels' => $todosChart->keys(),
                'data' => $todosChart->values(),
            ],
            'projects' => [
                'labels' => $projectsChart->keys(),
                'data' => $projectsChart->values(),
            ],
        ];
    }

    public function getApplicationsChart()
    {
        $applicationsChart = \App\Models\Application::where('status', 'Enabled')
            ->select(\DB::raw("COUNT(*) as count"), 'name')
            ->groupBy('name')
            ->pluck('count', 'name');

        return [
            'labels' => $applicationsChart->keys(),
            'data'   => $applicationsChart->values(),
        ];
    }

    public function getAllStats(): array
    {
        return [
            'users'        => $this->getEntityStats(\App\Models\User::class, 'Users', 'user.index', 'bi-people-fill'),
            'applications' => $this->getEntityStats(\App\Models\Application::class, 'Applications', 'application.index', 'bi-app-indicator'),
            'customers'    => $this->getEntityStats(\App\Models\Customer::class, 'Customers', 'customer.index', 'bi-buildings-fill'),
            'contacts'     => $this->getEntityStats(\App\Models\Contact::class, 'Contacts', 'contact.index', 'bi-person-lines-fill'),
            'countries'    => $this->getEntityStats(\App\Models\Country::class, 'Countries', 'country.index', 'bi-flag-fill'),
            'taxes'        => $this->getEntityStats(\App\Models\Tax::class, 'Taxes', 'tax.index', 'bi-receipt'),
            'todos'        => $this->getEntityStats(\App\Models\ToDo::class, 'ToDo', 'todo.index', 'bi-check2-square'),

            // Special cases
            'invoices'     => $this->getInvoiceStats(),
            'projects'     => $this->getProjectStats(),
            'myapps'       => $this->getMyApps(),
            'charts'       => $this->getChartData(),
        ];
    }
}