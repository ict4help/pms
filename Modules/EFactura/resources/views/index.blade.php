@extends('layouts.app')

@section('title', __('eFactura'))

@section('content')

@if(auth()->user()->isAdmin(Modules\EFactura\Models\EFactura::class))

<div class="shadow p-3 mt-3 bg-body-tertiary rounded">

    <div class="d-flex align-items-center justify-content-between fs-4 mb-3">
        <div>
            <b>{{ __('eFactura')}}</b>
            <i class="bi bi-arrow-right-circle"></i>
        </div>
    </div>

    <div class="mb-3">
        <div class="input-group">
            <select class="form-select" name="invoice" id="invoiceID" required>
                <option value="" disabled selected>{{ __('Select invoice... show only PAID and UNSENT') }}</option>
                @foreach($invoices as $invoice)
                    <option value="{{ $invoice->invoice_number }}">{{ $invoice->invoice_number }}</option>
                @endforeach
            </select>
            <button id="generateBtn" class="btn btn-sm btn-dark text-white rounded ms-1">
                <i class="bi bi-file-earmark-arrow-down me-1"></i><b>{{ __('Generate XML') }}</b>
            </button>
            <button id="sendBtn" class="btn btn-sm btn-success rounded ms-1">
                <i class="bi bi-upload me-1"></i><b>{{ __('Send to ANAF') }}</b>
            </button>
            <button id="statusBtn" class="btn btn-sm btn-info text-white rounded ms-1">
                <i class="bi bi-info-circle me-1"></i><b>{{ __('Check Status') }}</b>
            </button>
            <button id="downloadBtn" class="btn btn-sm btn-warning rounded ms-1">
                <i class="bi bi-download me-1"></i><b>{{ __('Download Result') }}</b>
            </button>
        </div>
    </div>

    <pre id="output" style="background:#f8f9fa;padding:1rem;border:1px solid #ddd;height:200px;overflow:auto;"></pre>

    <div class="p-3">
        @include('efactura::status.invoice_export_status')
    </div>

</div>

@else
<div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbidden access on this page. Please contact the Admin!
</div>
@endif
@stop

@section('scripts')
<script>
let lastId = null;

// Buttons
const generateBtn = document.getElementById('generateBtn');
const sendBtn = document.getElementById('sendBtn');
const resendBtn = document.getElementById('resendBtn');
const statusBtn = document.getElementById('statusBtn');
const downloadBtn = document.getElementById('downloadBtn');
const output = document.getElementById('output');

// Initial state
sendBtn.disabled = true;
statusBtn.disabled = true;
downloadBtn.disabled = true;

// Reset workflow when changing invoice
document.getElementById('invoiceID').addEventListener('change', () => {
    sendBtn.disabled = true;
    statusBtn.disabled = true;
    downloadBtn.disabled = true;
    lastId = null;
    output.textContent = '';
});

// Generate XML
generateBtn.addEventListener('click', async (e) => {
    e.preventDefault();
    const invoice = document.getElementById('invoiceID').value;
    if(!invoice) return alert('Please select an invoice');

    const res = await fetch('{{ route("efactura.generateUBL") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json','X-CSRF-TOKEN': '{{ csrf_token() }}'},
        body: JSON.stringify({invoice})
    });

    const blob = await res.blob();
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = invoice + '.xml';
    a.click();

    output.textContent = `UBL XML generated for invoice: ${invoice}`;

    // Enable send button
    sendBtn.disabled = false;
    statusBtn.disabled = true;
    downloadBtn.disabled = true;
});

// Send to ANAF
sendBtn.addEventListener('click', async () => {
    sendBtn.disabled = true;
    output.textContent = 'Sending invoice to ANAF...';

    const invoiceID = document.getElementById('invoiceID').value;
    if (!invoiceID) {
        output.textContent = 'Please select an invoice first.';
        sendBtn.disabled = false;
        return;
    }

    const res = await fetch('{{ route("efactura.send") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ invoice: invoiceID })
    });

    const data = await res.json();
    lastId = data.id;

    output.textContent = JSON.stringify(data, null, 2);

    // Enable status button
    statusBtn.disabled = false;
    downloadBtn.disabled = true;
});

// Check Status
statusBtn.addEventListener('click', async () => {
    if(!lastId) return alert('Send an invoice first');

    statusBtn.disabled = true;
    output.textContent = 'Checking status...';

    const res = await fetch(`{{ url('efactura/status') }}/${lastId}`);
    const data = await res.json();
    output.textContent = JSON.stringify(data, null, 2);

    // Enable download button
    downloadBtn.disabled = false;
});

// Download Result
downloadBtn.addEventListener('click', async () => {
    if(!lastId) return alert('Send an invoice first');

    downloadBtn.disabled = true;
    output.textContent = 'Downloading result...';

    const res = await fetch(`{{ url('efactura/download') }}/${lastId}`);
    const blob = await res.blob();
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = lastId + '.zip';
    a.click();

    output.textContent = `Result downloaded: ${lastId}.zip`;
});

// Resend to ANAF
// Attach event listener to all resend buttons
document.querySelectorAll('#example .resendBtn').forEach(button => {
    button.addEventListener('click', async (e) => {
        e.preventDefault();
        const row = button.closest('tr');
        const invoiceID = row?.dataset.entryId; // "safe access if no invoices - else assuming <tr data-entry-id> is $invoice->id"
        const output = document.getElementById('output');

        if (!invoiceID) {
            output.textContent = 'Invoice ID not found for this row.';
            return;
        }

        button.disabled = true;
        output.textContent = `Resending invoice ${invoiceID} to ANAF...`;

        try {
            const res = await fetch(`{{ url('efactura/resend') }}/${invoiceID}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            });
            const data = await res.json();
            output.textContent = JSON.stringify(data, null, 2);
        } catch (err) {
            output.textContent = `Error resending invoice: ${err.message}`;
        } finally {
            button.disabled = false;
        }
    });
});

</script>
@endsection