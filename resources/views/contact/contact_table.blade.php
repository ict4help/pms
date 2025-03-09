<table id="exampleContactDashboard" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($contactall) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
    <thead style="width: 100%">
        <tr class="text-bg-secondary">
            <th>{{ __('Customer') }}</th>
            <th>{{ __('Title') }}</th>
            <th>{{ __('First Name') }}</th>
            <th>{{ __('Last Name') }}</th>
            <th>{{ __('Email') }}</th>
            <th>{{ __('Phone Number') }}</th>
            <th>{{ __('Status') }}</th>
            <th>{{ __('Created By') }}</th>
            <th>{{ __('Updated By') }}</th>
            <th>{{__('Options') }}</th>
        </tr>
    </thead>
    
    <tbody>
        @if (count($contactall) > 0)
            @foreach ($contactall as $contact)
            
                <tr data-entry-id="{{ $contact->id }}">
                    @if ($contact->customer_id === '0')
                    <td>N/A</td>
                    @else
                    <td>{!! $contact->customerName['name'] ?? ''!!}</td>
                    @endif                            
                    <td>{{ $contact->title }}</td>
                    <td>{{ $contact->firstname }}</td>
                    <td>{{ $contact->lastname }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->phonenumber }}</td>
                    <td>{{ $contact->status }}</td>
                    <td>{!! $contact->contactUserName['name'] ?? ''!!}</td>
                    <td>{!! $contact->contactUserName['name'] ?? ''!!}</td>
                    <td>
                        <div class="input-group">
                            <a href="{{ route('contact.show',[$contact->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                            <a href="{{ route('contact.edit',[$contact->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                            <form method="POST" action="{{ route('contact.destroy',[$contact->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                            @csrf
                            @method ('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}"></div></img></button>
                            </form>
                        </div>
                    </td>
                </tr>                                            
            @endforeach
        @else
        @endif
    </tbody>
</table>