@extends('layouts.app')

@section('content')

<title>{{ __('general.Documentation') }}</title>

<div class="container">

    <strong>Manage projects, allocate resources, and monitor progress in real time with our intuitive Project Management System [PMS]</strong>
    <ul><li>Build on Laravel 11 Framework, PHP 8.3.6 and MySQL 8.3.0</li><li>Full Source Code Included</li><li>Credentials to log in - superadmin@admin.com/superadmin123456 | admin@admin.com/admin123456 | user@admin.com/user123456)</li><li><a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a></li></li><li><a href="https://pmsdemo.allinsidemarket.eu/documentation" target="_blank">Documentation</a></li><li><a href="https://youtu.be/Ht9608aT4uY" target="_blank">Video Documentation</a></li></ul>

    <hr>

    <h3>Demo</h3>

    <p>
        <a href="{{url('https://pmsdemo.allinsidemarket.eu')}}" target="_blank">https://pmsdemo.allinsidemarket.eu</a>
    </p>

    <h3>Documentation</h3>

    <p>
        <a href="{{url('documentation')}}" target="_blank">https://pmsdemo.allinsidemarket.eu/documentation</a>

    <h3>Features</h3>
    <hr>
    <ul>
        <li><strong>Dashboard</strong> – Provides an overview of project status, tasks, team activities, and key metrics in a user-friendly interface.</li>
        <li><strong>Settings</strong> – Allows users to customize system preferences, user roles, permissions, and notification settings.</li>
        <li><strong>Customers</strong> – Manages customer profiles, contact details, project history, and interactions.</li>
        <li><strong>Suppliers</strong> – Keeps track of supplier information, purchase records, and contracts.</li>
        <li><strong>Invoices</strong> – Handles invoice generation, tracking, payment status updates, and financial reporting.</li>
        <li><strong>Tasks</strong> – Enables task creation, assignment, deadlines, and progress tracking for better team collaboration.</li>
        <li><strong>Projects</strong> – Manages project planning in a structured way.</li>
        <li><strong>ToDo</strong> – A simple todo list for users to track daily or personal tasks that may not be part of a project.</li>
        <li><strong>Taxes</strong> – Manages tax settings, calculations, and compliance for invoices and financial records.</li>
        <li><strong>Roles & Permissions</strong> – Defines user roles and access levels to ensure security and proper workflow management.</li>
        <li><strong>Secure Authentication</strong> – Implements secure login and encryption for data protection.</li>
        <li><strong>Password Change and Reset</strong> – Allows users to change their passwords and a secure method to reset forgotten passwords via reset link.</li>
    </ul>

    <hr>

    <h3><strong data-start="75" data-end="95">Important Notice</strong></h3><p data-start="99" data-end="545">✔ We highly recommend reviewing the demo before completing your purchase.<br data-start="172" data-end="175">✔ Due to the nature of digital products, refunds are not possible after download.<br data-start="256" data-end="259">✔ Need assistance? Contact us at <strong data-start="292" data-end="351"><a data-start="294" data-end="349" rel="noopener">https://helpdesk.allinsidemarket.eu</a></strong> with your purchase key.<br data-start="375" data-end="378">✔ Support inquiries may take up to <strong data-start="493" data-end="505">48 hours</strong> due time zone differences.</p>

    <p>Please check our video on <a href="https://youtu.be/Ht9608aT4uY" target="_blank">YOUTUBE</a></p>
    <p>Check the <a href="https://pmsdemo.allinsidemarket.eu" target="_blank">DEMO</a></p>
    <p>You can thank to <a href="https://allinsidemarket.eu" target="_blank">Allinside Market Codes</a></p>
    <p>You can buy me a coffee <a href="https://buymeacoffee.com/allinside" target="_blank">Allinside</a></p><a href="https://buymeacoffee.com/allinside/extras" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;" ></a>

</div>
@stop