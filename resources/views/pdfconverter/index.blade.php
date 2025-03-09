@extends('layouts.app')

@section('content')

<title>{{ __('PDFtoXML Converter') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('PDFtoXML Converter')}}</b>
    <button class="btn btn-md btn-outline-info"><a href="{{route('customer.create')}}"><b>{{ __('CREATE') }}</b></a></button></div><hr>

    <h1>Convert PDFs in Local Folder to XML</h1>
    <!-- <form action="{{ url('/convert-pdfs') }}" method="GET"> -->
    <form enctype="multipart/form-data" method="GET" action="{{ route('convertPdfToXml') }}">
    @csrf
    @method('GET')

        <button type="submit">Convert PDFs</button>

    </form>

</div>
@stop