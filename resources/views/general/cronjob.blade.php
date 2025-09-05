<div id="site-cronjob" class="generals-panel">
    <div class="card">
        <div class="card-header">{{ __('CronJob') }} | {{ __('Setting') }}
            <form action="{{ route('update.cleanup') }}" method="POST" style="display: inline;" class="no-change-detection" onsubmit="return confirm('Are you sure you want to run cleanup?');">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger float-end">
                    🧹 {{ __('Run Update Logs Cleanup') }}
                </button>
            </form>
        </div>
        <div class="card-body">
            <form enctype="multipart/form-data" method="POST" action="{{ route('general.update', $general->id) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <div class="bg-success p-2 text-dark bg-opacity-25 p-4">
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Run Cron Job Artisan Command') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Run_Cron_Job_Artisan_Command_Info') }}"></i></span>
                            <div class="input-group mb-4">
                                <select class="form-select" name="cronjobartisancommand" id="runCronJobArtisanCommand" aria-label="runCronJobArtisanCommand" required>
                                    <option value="" selected>{{ __('Select') }}</option>
                                    @php
                                        $cronjobartisancommand2 = ['YES', 'NO'];
                                    @endphp
                                    @foreach ($cronjobartisancommand2 as $cronjobartisancommand1)
                                        <option value="{{ $cronjobartisancommand1 }}" {{ $general->cronjobartisancommand === $cronjobartisancommand1 ? 'selected' : '' }}>
                                            {{ $cronjobartisancommand1 }}
                                        </option>
                                    @endforeach            
                                </select>
                                <button type="submit" class="btn btn-outline-success">{{ __('Save') }}</button>
                            </div>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Run_Cron_Job_Artisan_Command_Windows_Info') }}"></i></span>
                            <input type="text" class="form-control mb-4" name="cronForLinux" value="{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\mycar\artisan run:artisancommands >> C:\wamp64\www\mycar\storage\logs\cron.log 2>&1' }}" disabled>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Linux - cPanel') }}</label>
                            <input type="text" class="form-control" name="cronForLinux" value="{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:artisancommands >> /tmp/cronArtisanCommands.log 2>&1' }}" disabled>
                        </div>

                        <hr>

                        <div class="bg-success p-2 text-dark bg-opacity-25 p-4">
                            <label class="form-label" for="runCronJobUpdateClear">{{ __('Run Cron Job Update Clear') }}</label><br>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Run_Cron_Job_Update_Clear_Windows_Info') }}"></i></span>
                            <input type="text" class="form-control mb-4" name="cronForLinux" value="{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\mycar\artisan run:updatecleanup >> C:\wamp64\www\mycar\storage\logs\cron.log 2>&1' }}" disabled>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Linux - cPanel') }}</label>
                            <input type="text" class="form-control" name="cronForLinux" value="{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:updatecleanup >> /tmp/cronUpdateLogs.log 2>&1' }}" disabled>
                        </div>
                    </div>         
                </div>                
            </form>
        </div>
    </div>
</div>