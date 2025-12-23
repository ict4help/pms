<div class="table-responsive">
    <table id="examplePayment" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($creditnotes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
        <thead>
            <tr class="text-bg-secondary">
                <th>{{ __('ID') }}</th>
                <th>{{ __('Credit Note No.') }}</th>
                <th>{{ __('Date') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Option') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($creditnotes) > 0)
                @foreach ($creditnotes as $creditnote)
                
                    <tr data-entry-id="{{ $creditnote->id }}">
                        <td>{{ $creditnote->id }}</td>
                        <td><a href="{{ route('creditnote.show',[$creditnote->id]) }}" target="_blank">{{ $creditnote->creditnote_number }}</a></td>
                        <td>{{ $creditnote->creditnotedate }}</td>
                        <td>{{ $creditnote->creditnoteNoteItem->sum('totalbrut') }}</td>
                        @if($creditnote->status == 'Open')
                        <td class="bg-danger text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Apply the Amount to the Invoice to Close the Credit Note!">{{ $creditnote->status }}</td>
                        @else
                        <td>{{ $creditnote->status }}</td>
                        @endif
                        <td>
                            <div class="input-group">
                                @if($creditnote->status == 'Open')
                                <a href="#" class="btn btn-sm btn-outline-success apply-invoice-btn" data-id="{{ $creditnote->id }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Apply to Invoice"><i class="bi bi-arrow-repeat"></i></a>
                                @else
                                @endif
                                <form method="POST" action="{{ route('creditnote.destroy',[$creditnote->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                @csrf
                                @method ('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                </form>
                            </div>
                        </td>
                    </tr>                                            
                @endforeach
            @else
            @endif
        </tbody>
    </table>
</div>