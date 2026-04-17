@extends('layouts.pdf')

@section('content')

@php    
    use Carbon\Carbon;
@endphp

@if(Auth::user()->canRead())

<title>{{ __('CreditNote | View') }}</title>

    @if ($settings->show_site_logo == 'YES')
    <img class="logo-absolute" src="{{ $logoPath }}" alt="PMS">
    @else
    @endif
    <div class="CreditNote-container">
        <div class="top"><h2>Credit Note</h2></div>
        @if ($settings->show_creditnote_note == 'YES')
        <div class="toptext">{{ $creditnote->note }}</div><br><hr>
        @else
        @endif
        <table class="details-table">
            <thead>
                <tr>
                    <th class="table_th_col1"><!-- Supplier Section -->
                        <div class="section">
                            <!-- <div class="logo">Your Company Logo</div> -->
                            <h3>Bill From:</h3>
                            <p><h2><!-- <strong>Name:</strong> --> <strong>{{ $suppliers->name }}</strong></h2></p>
                            <div class="fs-3" style="word-wrap: break-word; word-break: break-word;"><!-- <strong>Address:</strong> --> {{ $suppliers->address }}</div>
                            <p><h3><strong>VAT No.:</strong> {{ $suppliers->vatnr }}</h3></p>
                            <p><h3><!-- <strong>Bank Name:</strong> --> {{ $suppliers->bank_name }}</h3></p>
                            <p><h3><!-- <strong>IBAN:</strong> --> {{ $suppliers->bank_account }}</h3></p>
                            <p><h3><!-- <strong>Phone:</strong> --> {{ $suppliers->phone }}</h3></p>
                            <p><h3><!-- <strong>Email:</strong> --> {{ $suppliers->email }}</h3></p>
                        </div>
                    </th>
                    <th class="table_th_col2"><!-- Header -->
                        <div class="header">
                            <div class="CreditNote-details">
                                <h2>Credit Note</h2>
                                <p><strong>Number: </strong> {{ $creditnote->CreditNote_number }}</p>
                                <p><strong>Date: </strong> {{ $creditnote->CreditNotedate }}</p>
                            </div>
                        </div>
                    </th>
                    <th class="table_th_col3"><!-- Customer Section -->
                        <div class="section">
                            <!-- <div class="logo">Your Company Logo</div> -->
                            <h3>Bill To:</h3>
                            <p><h2><!-- <strong>Name:</strong> --> {{ $customers->name }}</h2></p>
                            <div class="fs-3" style="word-wrap: break-word; word-break: break-word;"><!-- <strong>Address:</strong> --> {{ $customers->address }}</div>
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
                        <th style="background-color: black; color: white;">#</th>
                        <th style="background-color: black; color: white;">Item Name</th>
                        <th style="background-color: black; color: white;">Item Code</th>
                        <th style="background-color: black; color: white;">Tax</th>
                        <th style="background-color: black; color: white;">Unit</th>
                        <th style="background-color: black; color: white;">QTY</th>
                        <th style="background-color: black; color: white;">Price</th>
                        <th style="background-color: black; color: white;">Value</th>
                        <th style="background-color: black; color: white;">VAT</th>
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
                                <td>{!! $item->creditnoteItemItemsID['item_name'] ?? ''!!}</td>
                                <td>{{ $item->item_code }}</td>
                                <td>{{ $item->tax_id }}</td>
                                <td>{!! $item->creditnoteItemUnitID['unitname'] ?? ''!!}</td>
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
                <p><strong>Subtotal: </strong> {{ $customers->customerCurrency['currencysymbol'] }} {{ number_format($totalnet, 2) }}</p>
                <p><strong>Tax: </strong> {{ $customers->customerCurrency['currencysymbol'] }} {{ $totalvat }}</p>
                <p class="total">Total: {{ $customers->customerCurrency['currencysymbol'] }} {{ number_format($totalbrut, 2) }}</p>
            @else
                <p><strong>Subtotal: </strong>{{ number_format($totalnet, 2) }} {{ $customers->customerCurrency['currencysymbol'] }} </p>
                <p><strong>Tax: </strong>{{ $totalvat }} {{ $customers->customerCurrency['currencysymbol'] }} </p>
                <p class="total">Total: {{ number_format($totalbrut, 2) }} {{ $customers->customerCurrency['currencysymbol'] }} </p>
                @php
                    $overdue = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($creditnote->duedate);
                @endphp
                @if(($creditnote->status != 'Paid' && $creditnote->status != 'Calcelled' && $creditnote->status != 'Overdue') AND $overdue < 0)
                <p class="total" style="color: red;">Amount Due: {{ number_format($amountdue, 2) }} {{ $customers->customerCurrency['currencysymbol'] }} </p>
                @endif
            @endif
        </div>
        <hr>
    </div>
    
    <div class="footer">
        @if ($settings->show_customer_term == 'YES')
        Customer Notes:<p>{{ $customers->term }}</p><hr>
        @else
        @endif
        @if ($settings->show_company_note == 'YES')
        Company Notes:<p>{{ $companies->note }}</p><hr>
        @else
        @endif
        @if ($settings->show_company_term == 'YES')
        Company Terms:<p>{{ $companies->term }}</p><hr>
        @else
        @endif
        @if ($settings->show_supplier_term == 'YES')
        Supplier terms:<p>{{ $suppliers->term }}</p><hr>
        @else
        @endif
        @if ($settings->show_project_term == 'YES')
        Project terms:<p>{{ $projects->project_terms }}</p><hr>
        @else
        @endif
    </div>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop
