@extends('layouts.pdf')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<?php use App\Models\Invoice;?>

@if(Invoice::isUser())

<title>{{ __('Invoice | View') }}</title>

    <style>
        body { font-family: Arial, sans-serif; }
        .invoice-header { text-align: center; margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .total { text-align: right; font-weight: bold; }
    </style>


    <div class="invoice-header">
        <h1>Invoice</h1>
        <p>Invoice #{{ $invoices->id }}</p>
        <p>Date: {{ $invoices->invoicedate }}</p>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>No. CRT</th>
                <th>Item Name</th>
                <th>Item Code</th>
                <th>VAT</th>
                <th>Unit</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Value Net</th>
                <th>Value VAT</th>
            </tr>
        </thead>
        <tbody>
            @if (count($items) > 0)
            <?php $i = 0; ?>
                @foreach ($items as $item)
                    <?php $ii = ++$i; ?>
                    <tr>
                        <td>{{ $ii }}</td>
                        <td>{!! $item->invoiceItem['item_name'] ?? ''!!}</td>
                        <td>{{ $item->item_code }}</td>
                        <td>{{ $item->tax_id }}</td>
                        <td>{{ $item->unit }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $totalnet }}</td>
                        <td>{{ $totalvat }}</td>
                    </tr>
                @endforeach
            @else
            @endif
        </tbody>
    </table>
    <p class="total">Grand Total: {{ $totalbrut }}</p>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop
