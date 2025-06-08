@extends('layouts.app')

@section('content')

<?php use App\Models\InvoiceItem;?>

@if(InvoiceItem::isUser())

<title>{{ __('InvoiceItem | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('InvoiceItem')}}</b><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('Here you find all the invoices with the related Items') }}"></i></span></div><hr>

    <div class="p-3">
        <table id="exampleInvoiceItem" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($invoiceitems) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Invoice No.') }}</th>
                    <th>{{ __('Item') }}</th>
                    <th>{{ __('Item Code') }}</th>
                    <th>{{ __('Tax') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Unit') }}</th>
                    <th>{{ __('QTY') }}</th>
                    <th>{{ __('Discount') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($invoiceitems) > 0)
                    @foreach ($invoiceitems as $invoiceitem)
                    
                        <tr data-entry-id="{{ $invoiceitem->id }}">
                            <td>{{ $invoiceitem->id }}</td>
                            <td>{!! $invoiceitem->invoiceItemInvoice['invoice_number'] ?? ''!!}</td>
                            <td>{!! $invoiceitem->invoiceItemID['item_name'] ?? ''!!}</td>
                            <td>{{ $invoiceitem->item_code }}</td>
                            <td>{{ $invoiceitem->tax_id }}</td>
                            <td>{{ $invoiceitem->price }}</td>
                            <td>{!! $invoiceitem->invoiceItemUnitID['unitname'] ?? ''!!}</td>
                            <td>{{ $invoiceitem->qty }}</td>
                            <td>{{ $invoiceitem->discount }}</td>
                            <td>{!! $invoiceitem->invoiceItemUserName['name'] ?? ''!!}</td>
                            <td>{!! $invoiceitem->invoiceItemUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('invoiceitem.show',[$invoiceitem->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="View"><div class="{{ $iconview }}"></div></img></a>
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

@section('javascript')

<script type="text/javascript" >

    $('#exampleInvoiceItem').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    //scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '4%', targets: 0 }, { width: '10%', targets: 1 }, { width: '20%', targets: 2 }, { width: '20%', targets: 3 }, { width: '6%', targets: 4 }, { width: '6%', targets: 5 }, { width: '6%', targets: 6 }, { width: '6%', targets: 7 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop