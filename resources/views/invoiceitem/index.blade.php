@extends('layouts.app')

@section('content')

<?php use App\Models\InvoiceItem;?>

@if(InvoiceItem::isUser())

<title>{{ __('InvoiceItem | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('InvoiceItem')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('invoiceitem.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE invoiceitem') }}</b></a></button></div><hr>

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
                            <td>{!! $invoiceitem->invoiceItem['item_name'] ?? ''!!}</td>
                            <td>{!! $invoiceitem->invoiceItem['item_code'] ?? ''!!}</td>
                            <td>{{ $invoiceitem->tax_id }}</td>
                            <td>{{ $invoiceitem->price }}</td>
                            <td>{{ $invoiceitem->unit }}</td>
                            <td>{{ $invoiceitem->qty }}</td>
                            <td>{{ $invoiceitem->discount }}</td>
                            <td>{!! $invoiceitem->invoiceItemUserName['name'] ?? ''!!}</td>
                            <td>{!! $invoiceitem->invoiceItemUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('invoiceitem.show',[$invoiceitem->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                                    <!-- <a href="{{ route('invoiceitem.edit',[$invoiceitem->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('invoiceitem.destroy',[$invoiceitem->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}"></div></img></button>
                                    </form> -->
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
          //buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    //scrollX: true,
    responsive: true,
    columnDefs: [{ width: '4%', targets: 0 }, { width: '10%', targets: 1 }, { width: '20%', targets: 2 }, { width: '20%', targets: 3 }, { width: '6%', targets: 4 }, { width: '6%', targets: 5 }, { width: '6%', targets: 6 }, { width: '6%', targets: 7 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop