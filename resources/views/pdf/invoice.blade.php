@extends('layouts.pdf')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<?php use App\Models\Invoice;?>

@if(Invoice::isUser())

<title>{{ __('Invoice | View') }}</title>

    <div class="invoice-container">
        <div class="top"><h2>INVOICE</h2></div> <div class="toptext"><!-- {{ $companies->note }} --> {{ $customers->term }}</div><br><hr>
        <table class="details-table">
            <thead>
                <tr>
                    <th class="table_th_col1"><!-- Supplier Section -->
                        <div class="section">
                            <!-- <div class="logo">Your Company Logo</div> -->
                            <h3>Bill From:</h3>
                            <p><h2><!-- <strong>Name:</strong> --> <strong>{{ $suppliers->name }}</strong></h2></p>
                            <p><h3><!-- <strong>Address:</strong> --> {{ $suppliers->address }}</h3></p>
                            <p><h3><strong>VAT No.:</strong> {{ $suppliers->vatnr }}</h3></p>
                            <p><h3><!-- <strong>Bank Name:</strong> --> {{ $suppliers->bank_name }}</h3></p>
                            <p><h3><!-- <strong>IBAN:</strong> --> {{ $suppliers->bank_account }}</h3></p>
                            <p><h3><!-- <strong>Phone:</strong> --> {{ $suppliers->phone }}</h3></p>
                            <p><h3><!-- <strong>Email:</strong> --> {{ $suppliers->email }}</h3></p>
                        </div>
                    </th>
                    <th class="table_th_col2"><!-- Header -->
                        <div class="header">
                            <div class="invoice-details">
                                <h2>Invoice</h2>
                                <p><strong>Number: </strong> {{ $invoices->invoice_number }}</p>
                                <p><strong>Date: </strong> {{ $invoices->invoicedate }}</p>
                            </div>
                        </div>
                    </th>
                    <th class="table_th_col3"><!-- Customer Section -->
                        <div class="section">
                            <!-- <div class="logo">Your Company Logo</div> -->
                            <h3>Bill To:</h3>
                            <p><h2><!-- <strong>Name:</strong> --> {{ $customers->name }}</h2></p>
                            <p><h3><!-- <strong>Address:</strong> --> {{ $customers->address }}</h3></p>
                            <p><h3><!-- <strong>VAT No.:</strong> --> {{ $customers->vatnr }}</h3></p>
                            <p><h3><!-- <strong>Bank Name:</strong> --> {{ $customers->bank_name }}</h3></p>
                            <p><h3><!-- <strong>IBAN:</strong> --> {{ $customers->bank_account }}</h3></p>
                            <p><h3><!-- <strong>Phone:</strong> --> {{ $customers->phone }}</h3></p>
                        </div>
                    </th>
                </tr>
            </thead>
        </table>
        
        <hr>

        <!-- Items Section -->
        <div class="section">
            <h2>Item Details</h2>
            <table class="details-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>Item Code</th>
                        <th>Tax</th>
                        <th>Unit</th>
                        <th>QTY</th>
                        <th>Price</th>
                        <th>Value</th>
                        <th>VAT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>0</td>
                        <td>1</td>
                        <td>2</td>
                        <td>3</td>
                        <td>4</td>
                        <td>5</td>
                        <td>6</td>
                        <td>(5+6)</td>
                        <td>8</td>
                    </tr>
                    @if (count($items) > 0)
                    <?php $i = 0; ?>
                        @foreach ($items as $item)
                            <?php $ii = ++$i; ?>
                            <tr>
                                <td>{{ $ii }}</td>
                                <td>{!! $item->invoiceItem['item_name'] ?? ''!!}</td>
                                <td>{{ $item->item_code }}</td>
                                <td>{{ $item->tax_id }}</td>
                                <td>{!! $item->invoiceItemUnitID['unitname'] ?? ''!!}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ $item->price }}</td>
                                <td>{{ $item->totalnet }}</td>
                                <td>{{ $item->totalvat }}</td>
                            </tr>
                        @endforeach
                    @else
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Summary Section -->
        <div class="summary">
            @if($customers->currency_position == 'Before')
                <p><strong>Subtotal: </strong> {{ $customers->default_currency }} {{ number_format($totalnet, 2) }}</p>
                <p><strong>Tax: </strong> {{ $customers->default_currency }} {{ $totalvat }}</p>
                <p class="total">Total: {{ $customers->default_currency }} {{ number_format($totalbrut, 2) }}</p>
            @else
                <p><strong>Subtotal: </strong>{{ number_format($totalnet, 2) }} {{ $customers->default_currency }} </p>
                <p><strong>Tax: </strong>{{ $totalvat }} {{ $customers->default_currency }} </p>
                <p class="total">Total: {{ number_format($totalbrut, 2) }} {{ $customers->default_currency }} </p>
            @endif
        </div>
        <hr>
    </div>
    
    <div class="footer">
        Invoice Notes:<p>{{ $invoices->note }}</p><hr>
        Company Notes:<p>{{ $companies->note }}</p><hr>
        Company Terms:<p>{{ $companies->term }}</p><hr>
        Project terms:<p>{{ $projects->project_terms }}</p><hr>
        <!-- {{ $suppliers->term }} -->
        <!-- {{ $customers->term }} -->
    </div>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop
