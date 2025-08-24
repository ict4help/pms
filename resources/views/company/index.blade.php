@extends('layouts.app')

@section('content')

<?php use App\Models\Company;?>

@if(Company::isUser())

<title>{{ __('Company | View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('Company')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('company.create')}}"><span class="badge"><i class="bi bi-arrow-right-square"></i></span><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="exampleCompany" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($companies) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Company') }}</th>
                    <th>{{ __('VAT No.') }}</th>
                    <th>{{ __('CUI') }}</th>
                    <th>{{ __('CIF') }}</th>
                    <th>{{ __('Phone Number') }}</th>
                    <th>{{ __('Country') }}</th>
                    <th>{{ __('City') }}</th>
                    <th>{{ __('ZIP') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('County/Area') }}</th>
                    <th>{{ __('Address') }}</th>
                    <th>{{ __('Bank Name') }}</th>
                    <th>{{ __('Bank Account') }}</th>
                    <th>{{ __('Website') }}</th>
                    <th>{{ __('Curency') }}</th>
                    <th>{{ __('Status') }}</th>                    
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($companies) > 0)
                    @foreach ($companies as $company)
                    
                        <tr data-entry-id="{{ $company->id }}">
                            <td>{{ $company->id }}</td>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->vatnr }}</td>
                            <td>{{ $company->cuinr }}</td>
                            <td>{{ $company->cifnr }}</td>
                            <td>{{ $company->phonenumber }}</td>
                            <td>{{ $company->country_id }}</td>
                            <td>{{ $company->city }}</td>
                            <td>{{ $company->zip }}</td>
                            <td>{{ $company->email }}</td>
                            <td>{{ $company->county }}</td>
                            <td>{{ $company->address }}</td>
                            <td>{{ $company->bank_name }}</td>
                            <td>{{ $company->bank_account }}</td>
                            <td>{{ $company->website }}</td>
                            <td>{{ $company->default_currency }}</td>
                            <td>{{ $company->status }}</td>                            
                            <td>{!! $company->companyUserName['name'] ?? ''!!}</td>
                            <td>{!! $company->companyUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('company.show',[$company->id]) }}" class="btn btn-sm btn-outline-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('company.edit',[$company->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Edit')}}"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('company.destroy',[$company->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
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
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')

<script type="text/javascript" >

    $('#exampleCompany').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '10%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop