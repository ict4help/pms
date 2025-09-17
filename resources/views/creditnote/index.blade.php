@extends('layouts.app')

@section('title', __('Credit Note'))

@section('content')

@php
    use App\Models\CreditNoteItem;
    use Carbon\Carbon as Carbon;
@endphp

@section('content')

@if(auth()->user()->isAdmin(App\Models\CreditNote::class))

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Credit Note')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('creditnote.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($creditnotes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Invoice') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Code') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Created') }}</th>
                    <th>{{ __('Updated') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($creditnotes) > 0)
                    @foreach ($creditnotes as $creditnote)
                    
                        <tr data-entry-id="{{ $creditnote->id }}">
                            <td>{{ $creditnote->id }}</td>
                            <td><a href="{{ route('invoice.show',[$creditnote->invoice_id]) }}" target="_blank">{!! $creditnote->creditnoteInvoice['invoice_number'] ?? ''!!}</a></td>
                            <td>{{ $creditnote->typecode }}</td>
                            <td>{{ $creditnote->descriptioncode }}</td>                            
                            <td>{{ $creditnote->creditnotedate }}</td>
                            @php
                                $total = CreditNoteItem::where('creditnote_id', $creditnote->id)->sum('totalbrut');
                            @endphp
                            <td>{{ $total }}</td>
                            @if($creditnote->status == 'Open')
                            <td class="bg-danger text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Apply the Amount to the Invoice to Close the Credit Note!">{{ $creditnote->status }}</td>
                            @else
                            <td>{{ $creditnote->status }}</td>
                            @endif
                            <td>{!! $creditnote->creditnoteUserName['name'] ?? ''!!}</td>
                            <td>{!! $creditnote->creditnoteUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('creditnote.show',[$creditnote->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="View"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('creditnote.edit',[$creditnote->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Edit"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('creditnote.destroy',[$creditnote->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Delete"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                    <a href="{{ route('creditnote.generatePDF',[$creditnote->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Export PDF" target="_blank"><i class="bi bi-filetype-pdf"></i></a>
                                    <a href="{{ route('creditnote.cloneCreditNote',[$creditnote->id]) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Clone" onclick="return confirm('{{__('Clone Confirm')}}');"><i class="bi bi-copy"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-success apply-invoice-btn" data-id="{{ $creditnote->id }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Apply to Invoice"><i class="bi bi-arrow-repeat"></i></a>
                                </div>
                            </td>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
        @include('creditnote.applytoinvoice')
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascripts')
<script>
    $(document).on('click', '.apply-invoice-btn', function (e) {
        e.preventDefault();
        let creditnoteId = $(this).data('id');

        $.get("{{ url('/creditnote') }}/" + creditnoteId + "/showModal")
            .done(function (data) {
                // Fill modal fields
                $('#creditnote_id').val(data.creditnote_id);
                $('#invoice_id').val(data.invoice_id);
                $('#invoice_number').val(data.invoice_number);
                $('#invoicedate').val(data.invoicedate);
                $('#invoice_amount').val(data.invoice_amount);
                $('#paid').val(data.paid);
                $('#amount_due').val(data.amount_due.toFixed(2));
                $('#amount_credit').val(data.amount_credit);
                $('#remain_amount').val(data.remain_amount.toFixed(2));

                // ✅ Set max value for amount_credit input dynamically
                $('#amount_credit').attr('max', data.amount_due);

                // Show modal
                $('#applyInvoiceModal').modal('show');
            })
            .fail(function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    alert(xhr.responseJSON.error); // Simple alert
                    // Or show error nicely in your page with toastr/swal/etc.
                } else {
                    alert("An unexpected error occurred.");
                }
            });
    });

    // When typing in the credit amount input
    /*$(document).on('input', '#amount_credit', function () {
        let amountCredit = parseFloat($(this).val()) || 0;  
        let amountDue = parseFloat($('#amount_due').val()) || 0;

        // ✅ Set max value for amount_credit input dynamically
        if (amountCredit > amountDue) {
            amountCredit = amountDue;
            $(this).val(amountCredit.toFixed(2)); // clamp the value
        }

        // remain = invoiceAmount - amountCredit (so it decreases as you apply credit)
        let remain = amountDue - amountCredit;  

        $('#remain_amount').val(remain.toFixed(2));
    });*/

</script>
@endsection