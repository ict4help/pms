@extends('layouts.app')

@section('content')

<?php use App\Models\Supplier;?>

@if(Supplier::isUser())

<title>{{ __('Supplier | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Supplier')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('supplier.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($suppliers) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>                   
                    <th>{{ __('Supplier Name') }}</th>
                    <th>{{ __('VAT No.') }}</th>
                    <th>{{ __('CUI No.') }}</th>
                    <th>{{ __('CIF No.') }}</th>
                    <th>{{ __('Country') }}</th>
                    <th>{{ __('County/Area') }}</th>
                    <th>{{ __('City') }}</th>
                    <!-- <th>{{ __('ZIP') }}</th>
                    <th>{{ __('Address') }}</th>
                    <th>{{ __('Bank Name') }}</th>
                    <th>{{ __('Bank Account') }}</th>
                    <th>{{ __('Capital Stock') }}</th>
                    <th>{{ __('Phone') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Terms') }}</th> -->
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($suppliers) > 0)
                    @foreach ($suppliers as $supplier)
                    
                        <tr data-entry-id="{{ $supplier->id }}">
                            <td>{{ $supplier->id }}</td>                           
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->vatnr }}</td>
                            <td>{{ $supplier->cuinr }}</td>
                            <td>{{ $supplier->cifnr }}</td>
                            <!-- <td>{{ $supplier->country }}</td> -->
                            <td>{!! $supplier->countryName['countrycodeshort'] ?? ''!!}</td>
                            <td>{{ $supplier->county }}</td>
                            <td>{{ $supplier->city }}</td>
                            <!-- <td>{{ $supplier->zip }}</td>
                            <td>{{ $supplier->address }}</td>
                            <td>{{ $supplier->bank_name }}</td>
                            <td>{{ $supplier->bank_account }}</td>
                            <td>{{ $supplier->capital_stock }}</td>
                            <td>{{ $supplier->phone }}</td>
                            <td>{{ $supplier->email }}</td>
                            <td>{{ $supplier->status }}</td>
                            <td>{!! str_limit($supplier->term, 25) !!}</td> -->
                            <td>{!! $supplier->supplierUserName['name'] ?? ''!!}</td>
                            <td>{!! $supplier->supplierUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('supplier.show',[$supplier->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('supplier.edit',[$supplier->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('supplier.destroy',[$supplier->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                    <a href="{{ route('supplier.cloneSupplier',[$supplier->id]) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Clone" onclick="return confirm('{{__('Clone Confirm')}}');"><i class="bi bi-copy"></i></a>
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