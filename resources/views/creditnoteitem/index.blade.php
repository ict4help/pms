@extends('layouts.app')

@section('title', __('CreditNoteItem'))

@section('content')

@if(auth()->user()->isUser(App\Models\CreditNoteItem::class))

<div class="shadow p-3 text-start">

    <div class="fs-4"><b>{{ __('CreditNoteItem')}}</b><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('Here you find all the CreditNotes with the related Items') }}"></i></span></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($creditnoteitems) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('CreditNote No.') }}</th>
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
                @if (count($creditnoteitems) > 0)
                    @foreach ($creditnoteitems as $creditnoteitem)
                    
                        <tr data-entry-id="{{ $creditnoteitem->id }}">
                            <td>{{ $creditnoteitem->id }}</td>
                            <td>{!! $creditnoteitem->creditnoteItemCreditNoteID['creditnote_number'] ?? ''!!}</td>
                            <td>{!! $creditnoteitem->creditnoteItemItemsID['item_name'] ?? ''!!}</td>
                            <td>{{ $creditnoteitem->item_code }}</td>
                            <td>{{ $creditnoteitem->tax_id }}</td>
                            <td>{{ $creditnoteitem->price }}</td>
                            <td>{!! $creditnoteitem->creditnoteItemUnitID['unitname'] ?? ''!!}</td>
                            <td>{{ $creditnoteitem->qty }}</td>
                            <td>{{ $creditnoteitem->discount }}</td>
                            <td>{!! $creditnoteitem->creditnoteItemUserName['name'] ?? ''!!}</td>
                            <td>{!! $creditnoteitem->creditnoteItemUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('creditnoteitem.show',[$creditnoteitem->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="View"><div class="{{ $iconview }}"></div></img></a>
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