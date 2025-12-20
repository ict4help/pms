@extends('layouts.app')

@section('title', __('General | Edit'))

@section('content')

@if(Auth::user()->role_id == 1)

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
    <div class="fs-4 p-2">
        <b>{{ __('GENERAL') }} | {{ __('Edit') }}</b><hr>
    </div>

    <div class="row p-2">
        <form enctype="multipart/form-data" method="POST" action="{{ route('general.update', $general->id) }}" class="no-change-detection">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-6 mb-4">
                    <div class="row">
                        @include('general.top')
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-6 mb-4">
                    <div class="row">
                        @include('general.invoice_creditnote_pdf')
                    </div>
                    <div class="mt-2">
                        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Update') }}">
                        <a href="{{ route('general.index') }}" class="btn btn-sm btn-danger">Cancel</a>
                    </div>
                </div>
            </div>
            
        </form>
        <div class="col-md-12 mt-4">
            @include('general.accordion')
        </div>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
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