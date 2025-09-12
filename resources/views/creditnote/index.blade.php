@extends('layouts.app')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<?php use App\Models\CreditNote;?>

@if(CreditNote::isUser())

<title>{{ __('CreditNote | View') }}</title>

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
                    <th>{{ __('Paid') }}</th>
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
                            <td>{{ $creditnote->paid }}</td>
                            <td>{{ $creditnote->status }}</td>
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
                                </div>
                            </td>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop