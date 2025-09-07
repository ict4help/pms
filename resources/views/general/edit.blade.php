@extends('layouts.app')

@section('content')

<?php use App\Models\General;?>

@if(General::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('General') }}</title>

<!-- Popup modal -->
<div id="cron-popup" style="
    display: none;
    position: fixed;
    top: 20%;
    left: 50%;
    transform: translateX(-50%);
    background: #fff;
    border: 1px solid #ccc;
    padding: 20px;
    z-index: 9999;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    min-width: 300px;
    text-align: center;
">
    <div id="cron-popup-content">Running...</div>
    <button onclick="document.getElementById('cron-popup').style.display='none';" style="margin-top: 10px; background-color: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Close</button>
</div>

<div class="container-fluid shadow p-2 text-start"> 

    <div class="text-left fs-4"><b>{{ __('GENERAL') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('general.update', $general->id) }}" class="no-change-detection">
        @csrf
        @method('PUT')

        <div class="row p-3">
            <div class="col-md-6 mb-4">                
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="card text-start p-2">                        
                            <label class="input-group mb-2" for="appName">{{ __('Application Name') }}</label>
                            <input type="text" name="appname" value="{{ $general->appname }}" id="appName" class="form-control" aria-label="appName" required="true">
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card text-start p-2">                        
                            <label class="input-group mb-2" for="sitePath">{{ __('Site Path') }}</label>
                            <input type="text" name="sitepath" value="{{ $general->sitepath }}" id="sitePath" class="form-control" aria-label="sitePath" required="true">
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card text-start p-2">
                            <label class="input-group mb-2" for="showRegPage">{{ __('Show Registration Page') }}</label>
                            <select class="form-select" name="showregpage" id="showRegPage" aria-label="showRegPage" readonly>
                                @php
                                    $showregpage2 = ['YES', 'NO'];
                                @endphp
                                @foreach ($showregpage2 as $showregpage1)
                                    <option value="{{ $showregpage1 }}" {{ $general->showregpage === $showregpage1 ? 'selected' : '' }}>
                                        {{ __($showregpage1) }}
                                    </option>
                                @endforeach            
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card text-start p-2">
                            <label class="input-group mb-2" for="imgHeight">{{ __('Logo Height (px)') }}</label>
                            <input type="text" name="imgheight" value="{{ $general->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight" required="true">
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card text-start p-2">
                            <label class="input-group mb-2" for="imgWidth">{{ __('Logo Width (px)') }}</label>
                            <input type="text" name="imgwidth" value="{{ $general->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth" required="true">
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card text-start p-2">
                            <label class="input-group mb-2" for="showDoc">{{ __('Show Documentation') }}</label>
                            <select class="form-select" name="showdoc" id="showDoc" aria-label="showDoc" readonly>
                                @php
                                    $showdoc2 = ['YES', 'NO'];
                                @endphp
                                @foreach ($showdoc2 as $showdoc1)
                                    <option value="{{ $showdoc1 }}" {{ $general->showdoc === $showdoc1 ? 'selected' : '' }}>
                                        {{ __($showdoc1) }}
                                    </option>
                                @endforeach            
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card text-start p-2">
                            <label class="input-group mb-2" for="showDescr">{{ __('Show Description') }}</label>
                            <select class="form-select" name="showdescr" id="showDescr" aria-label="showDescr" readonly>
                                @php
                                    $showdescr2 = ['YES', 'NO'];
                                @endphp
                                @foreach ($showdescr2 as $showdescr1)
                                    <option value="{{ $showdescr1 }}" {{ $general->showdescr === $showdescr1 ? 'selected' : '' }}>
                                        {{ __($showdescr1) }}
                                    </option>
                                @endforeach            
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- {{ __('general.Menu Show Stylesheet') }} -->
            <div class="col-sm-6 mb-4">
                <div class="card text-start p-2">
                <div class="input-group">
                <label class="input-group-text text-success" for="menuStylesheetShowStatus">{{ __('Show Sidebar Menu & Stylesheet') }}</label>
                <select class="form-select" name="menustylesheetshowstatus" id="menuStylesheetShowStatus" aria-label="menuStylesheetShowStatus" required>
                    @php
                        $status1 = ['Enabled', 'Disabled'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $general->menustylesheetshowstatus === $status ? 'selected' : '' }}>
                            {{ __($status) }}
                        </option>
                    @endforeach            
                </select>
                </div>
                <label class="input-group-text text-success" for="menuStylesheetShow">{{ __('Menu Stylesheet Code') }}</label>
                @if($general->menustylesheetshowstatus == 'Enabled')
                <textarea type="textarea" name="menustylesheetshow" id="menuStylesheetShow" rows="13" class="form-control" aria-label="menuStylesheetShow" readonly>{{ $general->menustylesheetshow }}</textarea>
                </div>
                @else
                <textarea type="textarea" name="menustylesheetnotshow" id="menuStylesheetNotShow" rows="13" class="form-control" aria-label="menuStylesheetNotShow" readonly="true">{{ $general->menustylesheetnotshow }}</textarea>
                </div>
                @endif
            </div>
        </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Update') }}">
            <a href="{{ route('general.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </form>
</div>

<div class="col-md-12 mt-4">
    @include('general.accordion')
</div>

@elseif(General::isUser())
    @include('general.edit_for_user')
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')
    <script>
        document.getElementById('generate-key').addEventListener('click', function() {
            function generateRandomKey(length = 45) {
                // Allowed characters: uppercase, lowercase, digits, dash, underscore
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-_';
                let result = '';
                for (let i = 0; i < length; i++) {
                    result += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return result;
            }

            const input = document.getElementById('cronSecretKeyGen');
            input.value = generateRandomKey();
        });
    </script>

    <!-- Save only the changed data from sitebar -->
        <!-- Add a class on any other buttons ... to avoid been detected as no changed (class="no-change-detection") -->
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form:not(.no-change-detection)').forEach(form => { //We use no-change-detection class because the Java detect when something change in Setting and when the language is changed give error "no change detected", so this avoid checking the language change
                const initialValues = {};

                form.querySelectorAll('input, select, textarea').forEach(el => {
                    if (el.name) {
                        initialValues[el.name] = el.value;
                    }
                });

                form.addEventListener('submit', function (e) {
                    let hasChanges = false;

                    form.querySelectorAll('input, select, textarea').forEach(el => {
                        const name = el.name;
                        const value = el.value;

                        if (name && initialValues.hasOwnProperty(name)) {
                            if (initialValues[name] !== value) {
                                hasChanges = true;
                            } else if (!['_token', '_method'].includes(name)) {
                                el.disabled = true;
                            }
                        }
                    });

                    if (!hasChanges) {
                        e.preventDefault();
                        alert('No changes detected.');
                        form.querySelectorAll('[disabled]').forEach(el => el.disabled = false);
                    }
                });
            });
        });
    </script>

    <!-- Check the License -->
    <script>
        const currentLocale = "{{ app()->getLocale() }}"; // Blade passes Laravel's current locale

        document.getElementById('check-license-btn').addEventListener('click', function () {
            fetch("{{ route('license.check') }}")
            // console.log(window.location.pathname)
                .then(res => res.json().then(data => ({ status: res.status, body: data })))
                .then(({ status, body }) => {
                    const el = document.getElementById('license-result');

                    // Format date if available
                    const formatDate = (dateStr) => {
                        try {
                            const date = new Date(dateStr);
                            return new Intl.DateTimeFormat(currentLocale, {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            }).format(date);
                        } catch (e) {
                            return dateStr;
                        }
                    };

                    if (status === 200 && body.status === 'Active') {
                        let message = `<span class="text-success">${body.message ?? '✅ {!! __('✅ License is Active') !!}'}</span>`;

                        if (body.expired) {
                            message = `<span class="text-danger">{!! __('❌ The license has expired on ') !!} ${formatDate(body.end_date)}</span>`;
                        } else if (body.expiring_soon) {
                            message += `<br><span class="text-warning">{!! __('⚠️ The license expire soon on ') !!}: ${formatDate(body.end_date)}</span>`;
                        } else if (body.end_date) {
                            message += `<br>{!! __('⚠️ The license is valid until ') !!}: ${formatDate(body.end_date)}`;
                        }

                        el.innerHTML = message;
                    } else if (status === 404 && body.status === 'Inactive') {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('❌ License is Invalid') !!}'}</span>`;
                    } else {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('❌ Invalid license or server error') !!}'}</span>`;
                    }
                })
                .catch(() => {
                    document.getElementById('license-result').innerHTML =
                        `<span class="text-danger">{!! __('❌ Error checking license. Try again.') !!}</span>`;
                });
        });
    </script>

    <script>
        document.getElementById('run-cron-btn').addEventListener('click', function () {
            const token = @json($cronsecretkey);
            // const isCronEnabled = @json($cronjobstatus === 'Enabled');
            const isCronEnabled = @json(($cronjobstatus ?? '') === 'Enabled'); // We check also if cron_job_status is null 
            const popup = document.getElementById('cron-popup');
            const content = document.getElementById('cron-popup-content');

            // Show popup
            popup.style.display = 'block';

            if (!isCronEnabled) {
                content.innerHTML = `<span style="color: orange; font-size: 1.1rem;">⚠️ Cron job is disabled by admin.</span>`;
                return;
            }

            content.innerHTML = '⏳ Running cron...';

            fetch(`{{ url('/run-cron') }}?token=${encodeURIComponent(token)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Cron failed: ' + response.statusText);
                    }
                    return response.text();
                })
                .then(data => {
                    content.innerHTML = `<span style="color: green; font-size: 1.25rem;">✅ ${data}</span>`;
                })
                .catch(error => {
                    content.innerHTML = `<span style="color: red; font-size: 1.25rem;">❌ ${error.message}</span>`;
                });
        });
    </script>
@endsection