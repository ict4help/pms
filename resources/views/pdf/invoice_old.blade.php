@extends('layouts.pdf')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<?php use App\Models\Invoice;?>

@if(Invoice::isUser())

<title>{{ __('Invoice | View') }}</title>

    <div class="container">
        <div class="row">
            <div class="col-4 text-start">
                <!-- Header Section -->
                <div class="header">
                    <div class="logo">
                        {{ $suppliers->name }}
                    </div>
                    <div class="company-details">
                        <p>{{ $suppliers->vatnr }}</p>
                        <p>{{ $suppliers->cuinr }}</p>
                        <p>{{ $suppliers->cifnr }}</p>
                        <p>{{ $suppliers->address }}</p>
                        <p>{{ $suppliers->city }}, {{ $suppliers->country }}</p>
                        <p>{{ $suppliers->email }}</p>
                        <p>{{ $suppliers->phone }}</p>
                    </div>
                </div>
            </div>

            <div class="col-4 text-center">
                <!-- Invoice Details -->
                <div class= "row">
                    <div class="col text-center fs-2">Invoice</div>
                </div>

                <div class="invoice-details">
                    
                    <table>
                        <tr>
                            <th>Invoice No.</th>
                            <td>{{ $invoices->invoice_number }}</td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <td>{{ $invoices->invoicedate }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="col-4 text-end">
                <!-- Header Section -->
                <div class="header">
                    <div class="logo">
                        {{ $customers->name }}
                    </div>
                    <div class="company-details">
                        <p>{{ $customers->vatnr }}</p>
                        <p>{{ $customers->cuinr }}</p>
                        <p>{{ $customers->cifnr }}</p>
                        <p>{{ $customers->address }}</p>
                        <p>{{ $customers->city }}, {{ $customers->country }}</p>
                        <p>{{ $customers->email }}</p>
                        <p>{{ $customers->phone }}</p>
                    </div>
                </div>
            </div>
        </div>        

        <!-- Items Table -->
        <div class="items">
            <table>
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
        </div>

        <!-- Total -->
        <div class="total">
            Grand Total: {{ number_format($totalbrut, 2) }}
        </div>

        <!-- Footer -->
        <div class="footer">
            Thank you for your business!
        </div>
    </div>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop
