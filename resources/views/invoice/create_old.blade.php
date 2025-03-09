@extends('layouts.app')

@section('content')

<title>{{ __('Invoice') }}</title>

<div class="container-fluid shadow p-4 text-start"> 

    <div class="text-left fs-4"><b>{{ __('Invoice') }} | {{ __('Create') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('invoice.store') }}">
    @csrf

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-3 col-xlg-3 text-center mb-2">Invoice Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row" id="newrow">

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyId">{{ __('Company') }}</label>
                        <select class="form-select" name="company_id" id="companyId" aria-label="companyId" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="supplierId">{{ __('Supplier') }}</label>
                        <select class="form-select" name="supplier_id" id="supplierId" aria-label="supplierId" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($suppliers as $supplier) <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="customerId">{{ __('Customer') }}</label>
                        <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="projectId">{{ __('Project') }}</label>
                        <select class="form-select" name="project_id" id="projectId" aria-label="projectId" required="true">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach($projects as $project) <option value="{{ $project->id }}">{{ $project->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <!-- <label class="input-group mb-1" for="invoiceNumber">{{ __('Invoice Number') }}</label> -->
                        <input type="text" hidden name="invoice_number" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" placeholder="">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="invoiceDate">{{ __('Invoice Date') }}</label>
                        <input type="date" name="invoicedate" id="invoiceDate" class="form-control" aria-label="invoiceDate" placeholder="">
                    </div>

                    <div class="col-sm-6 mb-4">
                        <label class="input-group mb-1" for="dueDate">{{ __('Due Date') }}</label>
                        <input type="date" name="duedate" id="dueDate" class="form-control" aria-label="dueDate" placeholder="">
                    </div>

                    <div class="col-sm-12 mb-5">
                        <label class="input-group mb-1" for="InvoiceTypeCode">{{ __('Invoice Type Code') }}</label>
                        <select class="form-select" name="typecode" id="InvoiceTypeCode" aria-label="InvoiceTypeCode" required="true">
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            <option value="380">{{ __('380 - Sales invoice') }}</option>
                            <option value="381">{{ __('381 - Cancellation invoice or credit note') }}</option>
                            <option value="384">{{ __('384 - Corrected invoice') }}</option>
                            <option value="389">{{ __('389 - Self-invoice') }}</option>
                            <option value="751">{{ __('751 - Self-invoice') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-5">
                        <label class="input-group mb-1" for="DescriptionCode">{{ __('Description Code') }}</label>
                        <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode" required="true">
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            <option value="3">{{ __('3 - Invoice issue date') }}</option>
                            <option value="35">{{ __('35 - Actual delivery date') }}</option>
                            <option value="432">{{ __('432 - Payment date') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-3 mb-2">
                        <!-- <label class="input-group mb-1" for="statusInvoice">{{ __('Status') }}</label> -->
                        <select class="form-select" hidden name="status" id="statusInvoice" aria-label="statusInvoice" required="true">
                            <!-- <option value="" disabled selected>{{ __('Select an option...') }}</option> -->
                            <option value="Draft">{{ __('Draft') }}</option>
                            <option value="Overdue">{{ __('Overdue') }}</option>
                            <option value="Unpaid">{{ __('Unpaid') }}</option>
                            <option value="Paid">{{ __('Paid') }}</option>
                            <option value="Cancelled">{{ __('Cancelled') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="noteInvoice">{{ __('Note') }}</label>
                        <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" required rows="5"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-9 col-xlg-9 text-center">Item Details<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 p-4 mb-2">
                        <table id="exampleInvoice" class="display" style="width:100%">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Item</th>
                                    <th>Description</th>
                                    <th>VAT</th>                                    
                                    <th>Price</th>
                                    <th>Unit</th>
                                    <th>QTY</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>
                                        <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button>
                                    </th>
                                    <th>
                                        <!-- <input type="text" name="item_id" id="itemId" class="form-control" aria-label="itemId"> -->
                                        <select class="form-select" name="item_id" id="itemId" aria-label="itemId" required="true">
                                            <option value="" disabled selected>{{ __('Select...') }}</option>
                                            @foreach($items as $item) <option value="{{ $item->id }}">{{ $item->item_name }}</option>@endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <textarea name="item_description" id="itemDescription" class="form-control" aria-label="itemDescription" placeholder="here you'll see that item description after is selected..." readonly></textarea>
                                    </th>
                                    <!-- <th>
                                        <select class="form-select" name="item_description" id="itemDescription" aria-label="itemDescription" required="true">
                                            <option value="" disabled selected></option>
                                        </select>
                                    </th> -->
                                    <th>
                                        <input name="tax_id" id="taxId" class="form-control" aria-label="taxId" readonly>
                                    </th>
                                    <th>
                                        <input type="text" name="price" id="priceItem" class="form-control" aria-label="priceItem" readonly>
                                    </th>
                                    <th>
                                        <input type="text" name="unit" id="unitItem" class="form-control" aria-label="unitItem" readonly>
                                    </th>
                                    <th>
                                        <input type="text" name="qty" id="qtyItem" class="form-control" aria-label="qtyItem">
                                    </th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
        <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@stop

@section('javascript')

<script type="text/javascript"> 

    $(document).ready(function(){  
        var i=1;

        // Handle adding new rows
        $('#add').click(function(){  
           i++;

           $('#exampleInvoice').append('<tr id="row'+i+'"><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove"><i class="bi bi-x-square"></i></button></td><th><select class="form-select" name="item_id" id="itemId" aria-label="itemId" required="true"><option value="" disabled selected>{{ __("Select...") }}</option>@foreach($items as $item) <option value="{{ $item->id }}">{{ $item->item_name }}</option>@endforeach</select></th><th><textarea name="item_description" id="itemDescription" class="form-control" aria-label="itemDescription" readonly></textarea></th><th><input type="text" name="tax_id" id="taxId" class="form-control" aria-label="taxId" readonly></th><th><input type="text" name="price" id="priceItem" class="form-control" aria-label="priceItem" readonly></th><th><input type="text" name="unit" id="unitItem" class="form-control" aria-label="unitItem" readonly></th><th><input type="text" name="qty" id="qtyItem" class="form-control" aria-label="qtyItem"></th></tr>');  
        });

        // Handle row removal
        $(document).on('click', '.btn_remove', function(){  
           var button_id = $(this).attr("id");
           //console.log(button_id);  
           $('#row'+button_id+'').remove();  
        });

    });

</script>

<script type="text/javascript">      

        $('#itemId').on('change', function(e){
            var item_id1 = e.target.value;
            //console.log(item_id1);

           // Perform the AJAX call
            $.get('{{url('itemid-dropdown')}}?item_id=' + item_id1, function(data){
                    //console.log(item_id);
                    $('#itemDescription').empty();
                    $('#taxId').empty();
                    $('#priceItem').empty();
                    $('#unitItem').empty();
                $.each(data, function(create, pathObj){
                    //$('#itemDescription').append('Please choose one');
                    //$('#itemDescription').append('<option value="' + pathObj.item_description +'">'+ pathObj.item_description +'</option');
                    $('#itemDescription').append('<input value="' + pathObj.item_description +'">'+ pathObj.item_description +'</input');
                    $('#taxId').val(""+ pathObj.tax_id +""); //use this val for input fields
                    $('#priceItem').val(""+ pathObj.price +""); //use this val for input fields
                    $('#unitItem').val(""+ pathObj.unit +""); //use this val for input fields
                });
            });
        });

</script>

@stop