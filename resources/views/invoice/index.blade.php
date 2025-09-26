@extends('layouts.app')

@php 
    use App\Models\Invoice;
    use App\Models\InvoiceItem;
    use Carbon\Carbon as Carbon;
@endphp

@section('title', __('Invoice'))

@section('content')

@if(auth()->user()->isUser(App\Models\Invoice::class))

<div class="shadow p-3 text-start">

    <div class="fs-4"><b>{{ __('Invoice')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('invoice.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>
    @include('invoice.index_top')

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($invoices) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Invoice No.') }}</th>
                    <th>{{ __('Company') }}</th>
                    <th>{{ __('Supplier') }}</th>
                    <th>{{ __('Customer') }}</th>
                    <th>{{ __('Project') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Code') }}</th>                    
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Due Date') }}</th>
                    <th>{{ __('Overdue') }}</th>                    
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Total') }}</th>
                    <th>{{ __('Paid') }}</th>
                    <!-- <th>{{ __('Assigned') }}</th> -->
                    <!-- <th>{{ __('Created') }}</th>
                    <th>{{ __('Updated') }}</th> -->
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($invoices) > 0)
                    @foreach ($invoices as $invoice)
                    
                        <tr data-entry-id="{{ $invoice->id }}">
                            <td>{{ $invoice->id }}</td>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td><a href="{{ route('company.show',[$invoice->company_id]) }}" target="_blank">{!! $invoice->invoiceCompany['name'] ?? ''!!}</a></td>
                            <td><a href="{{ route('supplier.show',[$invoice->supplier_id]) }}" target="_blank">{!! $invoice->invoiceSupplier['name'] ?? ''!!}</a></td>
                            <td><a href="{{ route('customer.show',[$invoice->customer_id]) }}" target="_blank">{!! $invoice->invoiceCustomer['name'] ?? ''!!}</a></td>
                            <td><a href="{{ route('project.show',[$invoice->project_id]) }}" target="_blank">{!! $invoice->invoiceProject['name'] ?? ''!!}</a></td>
                            <td>{{ $invoice->typecode }}</td>
                            <td>{{ $invoice->descriptioncode }}</td>
                            <td>{{ $invoice->invoicedate }}</td>
                            <td>{{ $invoice->duedate }}</td>
                            @php
                                // $invoiceduedate = Carbon::parse($invoice->duedate)->format('Y-m-d');
                                $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($invoice->duedate);
                            @endphp
                            @if (($invoice->status != 'Paid' && $invoice->status != 'Cancelled' && $invoice->status != 'Draft') AND $overdue < 0)
                            <td>{{ $overdue }} days <i class="bi bi-bell text-danger"></i></td>
                            @else
                            <td>N/A <i class="bi bi-bell text-success"></i></td>
                            @endif
                            @php
                                $totalbrut = InvoiceItem::where('invoice_id', $invoice->id)->sum('totalbrut');
                                $paymentstatus = $invoice->paid - $totalbrut;
                            @endphp
                            @if (($invoice->status != 'Cancelled' && $invoice->status != 'Draft') AND $paymentstatus < 0)
                            <td>{{ $invoice->status }} <i class="bi bi-bell text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="The Invoice is Unpaid!"></i></td>
                            @elseif (($invoice->status != 'Cancelled' && $invoice->status != 'Draft'&& $invoice->status != 'Paid') AND $paymentstatus == 0)
                            <td>{{ $invoice->status }} <i class="bi bi-bell text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="The Invoice is Paid. You should change the status!"></i></td>
                            @else
                            <td>{{ $invoice->status }}</td>
                            @endif
                            <td>{{ $totalbrut }}</td>
                            @if($paymentstatus > 0)
                            <td class="bg-danger text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="You own money!">{{ $invoice->paid }}</td>
                            @elseif($paymentstatus < 0)
                            <td class="bg-warning text-red" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="The Invoice is Unpaid!">{{ $invoice->paid }}</td>
                            @else
                            <td>{{ $invoice->paid }}</td>
                            @endif
                            <!-- <td>{!! $invoice->invoiceAssigned['name'] ?? ''!!}</td> -->
                            <!-- <td>{!! $invoice->invoiceUserName['name'] ?? ''!!}</td>
                            <td>{!! $invoice->invoiceUpdatedUserName['name'] ?? ''!!}</td> -->
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('invoice.show',[$invoice->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="View"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('invoice.edit',[$invoice->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Edit"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('invoice.destroy',[$invoice->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Delete"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                    <a href="{{ route('invoice.generatePDF',[$invoice->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Export PDF" target="_blank"><i class="bi bi-filetype-pdf"></i></a>
                                    <a href="{{ route('invoice.cloneInvoice',[$invoice->id]) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Clone" onclick="return confirm('{{__('Clone Confirm')}}');"><i class="bi bi-copy"></i></a>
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
    {{ __('Forbiden access') }}
    </div>
@endif
@stop