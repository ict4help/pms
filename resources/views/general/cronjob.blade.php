<div id="site-cronjob" class="generals-panel">
    <div class="card">
        <div class="card-header">🧭 {{ __('CronJob') }} | {{ __('Setting') }}
            <form action="{{ route('update.cleanup') }}" method="POST" style="display: inline;" class="no-change-detection" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                @csrf
                <i class="bi bi-arrow-right-circle"></i>                
                <button type="submit" class="btn btn-sm btn-danger">
                    {{ __('Run Update Logs Cleanup & Artisan Commands') }}
                </button>
            </form>
            <button id="run-cron-btn" class="btn btn-sm btn-primary" id="cron-result" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('Run all Cron Jobs <p> [Artisan Commands, Updates Clean Up, Invoice, Projects, Tasks, ToDos...]') }}" data-bs-custom-class="custom-tooltip">{{ __('Run All Cron Jobs') }}</button>
            <div class="float-end responsive-container">                   
                <button class="btn btn-sm btn-dark text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('Run ToDo Cron Job') }}" data-bs-custom-class="custom-tooltip"><a href="{{route('cronjob_todo')}}"><span class="badge"><i class="bi bi-arrow-right-short"></i></span><b class="text-white">{{ __('ToDo') }}</b></a></button>
                <button class="btn btn-sm btn-dark text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('Run Task Cron Job') }}" data-bs-custom-class="custom-tooltip"><a href="{{route('cronjob_task')}}"><span class="badge"><i class="bi bi-arrow-right-short"></i></span><b class="text-white">{{ __('Task') }}</b></a></button>
                <button class="btn btn-sm btn-dark text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('Run Project Cron Job') }}" data-bs-custom-class="custom-tooltip"><a href="{{route('cronjob_project')}}"><span class="badge"><i class="bi bi-arrow-right-short"></i></span><b class="text-white">{{ __('Project') }}</b></a></button>
                <button class="btn btn-sm btn-dark text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('Run Invoice Cron Job') }}" data-bs-custom-class="custom-tooltip"><a href="{{route('cronjob_invoice')}}"><span class="badge"><i class="bi bi-arrow-right-short"></i></span><b class="text-white">{{ __('Invoice') }}</b></a></button>&nbsp;
            </div>            
        </div>
        <div class="card-body">
            <form enctype="multipart/form-data" method="POST" action="{{ route('general.update', $general->id) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <div class="bg-success p-2 text-dark bg-opacity-25 p-4">
                            <div class="input-group">
                                <label class="input-group-text text-success" for="cronSecretKey">{{ __('Cron Job Status') }}</label>
                                <i class="bi bi-exclamation-circle text-danger fs-4" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('Add this to your server’s crontab to trigger the scheduler') }}" data-bs-content="{{ __('For cPanel<br>cd /home2/path/to/your/domain/folder && /usr/local/bin/ea-php82(or your domain php assigned) artisan check:invoice-alerts (then change this with our next 3 commands (check:project-alerts) and (check:task-alerts) and (check:todo-alerts)) >> /tmp/(e.g. InvoiceAlert and change the name for each schedule command like ProjectAlert...).log 2>&1<hr>for Local Server<br>') }}{{ $command }}"></i>&nbsp;
                                <select class="form-select" name="cron_job_status" id="cronSecretKey" aria-label="cronSecretKey" required>
                                    @php
                                        $status1 = ['Enabled', 'Disabled'];
                                    @endphp
                                    @foreach ($status1 as $status)
                                        <option value="{{ $status }}" {{ $general->cron_job_status === $status ? 'selected' : '' }}>
                                            {{ __($status) }}
                                        </option>
                                    @endforeach            
                                </select>
                                <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                            </div>
                            <span class="input-group-text" id="generate-key">Generate Random Key &nbsp;<!--  <i class="bi bi-plus-lg"> --></i><input type="text" name="cron_secret_key" value="{{ $general->cron_secret_key }}" maxlength="45" id="cronSecretKeyGen" class="form-control" aria-label="cronSecretKeyGen" readonly required></span>
                            <div class="fs-6 text-danger"><I>The Status is used to Run All Cron Jobs - You find Alert Status in Settings-Email Logs page</I></div>
                            <div class="fs-6 text-danger"><I>The key is used by All Cron Jobs as token for security reason</I></div><hr>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('Create a .bat file and paste the hereunder command inside. The file will be used in the Task Scheduler Action TAB') }}"></i></span>
                            <input type="text" class="form-control mb-4" name="cronForLinux" value="{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\pms\artisan run:allcronjobs >> C:\wamp64\www\pms\storage\logs\allCronJobsLogs.log 2>&1' }}" disabled>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Linux - cPanel') }}</label>
                            <input type="text" class="form-control" name="cronForLinux" value="{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:allcronjobs >> /tmp/allCronJobsLogs.log 2>&1' }}" disabled>
                        </div>
                        <hr>
                        <div class="bg-success p-2 text-dark bg-opacity-25 p-4">
                            <label class="form-label" for="runCronJobUpdateClear">{{ __('Run Cron Job Update Clear') }}</label><br><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('Run the Update Clear Commands. Before selection <YES> you have to create a Cron Job in cPanel or Windows Task Scheduler to run on a specific time (like 12 AM daily)') }}"></i></span>
                            <div class="input-group mb-4">
                                <select class="form-select" name="cronjobupdateclearcommandstatus" id="runCronJobArtisanCommand" aria-label="runCronJobArtisanCommand" required>
                                    <option value="" selected>{{ __('Select') }}</option>
                                    @php
                                        $cronjobartisancommand2 = ['YES', 'NO'];
                                    @endphp
                                    @foreach ($cronjobartisancommand2 as $cronjobartisancommand1)
                                        <option value="{{ $cronjobartisancommand1 }}" {{ $general->cronjobupdateclearcommandstatus === $cronjobartisancommand1 ? 'selected' : '' }}>
                                            {{ $cronjobartisancommand1 }}
                                        </option>
                                    @endforeach            
                                </select>
                                <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                            </div>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('Create a .bat file and paste the hereunder command inside. The file will be used in the Task Scheduler Action TAB') }}"></i></span>
                            <input type="text" class="form-control mb-4" name="cronForLinux" value="{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\pms\artisan run:updatecleanup >> C:\wamp64\www\pms\storage\logs\cronUpdateLogs.log 2>&1' }}" disabled>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Linux - cPanel') }}</label>
                            <input type="text" class="form-control" name="cronForLinux" value="{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:updatecleanup >> /tmp/cronUpdateLogs.log 2>&1' }}" disabled>
                        </div>
                        <hr>
                        <div class="bg-success p-2 text-dark bg-opacity-25 p-4">
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Run Cron Job Artisan Command') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('Run the Artisan Commands. Before selection <YES> you have to create a Cron Job in cPanel or Windows Task Scheduler to run on a specific time (like 12 AM daily)') }}"></i></span>
                            <div class="input-group mb-4">
                                <select class="form-select" name="cronjobartisancommandstatus" id="runCronJobArtisanCommand" aria-label="runCronJobArtisanCommand" required>
                                    <option value="" selected>{{ __('Select') }}</option>
                                    @php
                                        $cronjobartisancommand2 = ['YES', 'NO'];
                                    @endphp
                                    @foreach ($cronjobartisancommand2 as $cronjobartisancommand1)
                                        <option value="{{ $cronjobartisancommand1 }}" {{ $general->cronjobartisancommandstatus === $cronjobartisancommand1 ? 'selected' : '' }}>
                                            {{ $cronjobartisancommand1 }}
                                        </option>
                                    @endforeach            
                                </select>
                                <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                            </div>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('Create a .bat file and paste the hereunder command inside. The file will be used in the Task Scheduler Action TAB') }}"></i></span>
                            <input type="text" class="form-control mb-4" name="cronForLinux" value="{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\pms\artisan run:artisancommands >> C:\wamp64\www\pms\storage\logs\cronArtisanCommands.log 2>&1' }}" disabled>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Linux - cPanel') }}</label>
                            <input type="text" class="form-control" name="cronForLinux" value="{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:artisancommands >> /tmp/cronArtisanCommands.log 2>&1' }}" disabled>
                        </div>
                        <hr>
                    </div>         
                </div>                
            </form>
        </div>
    </div>
</div>