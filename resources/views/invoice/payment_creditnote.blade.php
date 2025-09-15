<div class="table-responsive">
    <table id="examplePayment" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($creditnotes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
        <thead>
            <tr class="text-bg-secondary">
                <th>{{ __('ID') }}</th>
                <th>{{ __('Credit Note No.') }}</th>
                <th>{{ __('Date') }}</th>
                <th>{{ __('Paid') }}</th>
                <th>{{ __('Status') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($creditnotes) > 0)
                @foreach ($creditnotes as $creditnote)
                
                    <tr data-entry-id="{{ $creditnote->id }}">
                        <td>{{ $creditnote->id }}</td>
                        <td><a href="{{ route('creditnote.show',[$creditnote->id]) }}" target="_blank">{{ $creditnote->creditnote_number }}</a></td>
                        <td>{{ $creditnote->creditnotedate }}</td>
                        <td>{{ $creditnote->creditnoteItemID->sum('totalbrut') }}</td>
                        <td>{{ $creditnote->status }}</td>
                    </tr>                                            
                @endforeach
            @else
            @endif
        </tbody>
    </table>
</div>