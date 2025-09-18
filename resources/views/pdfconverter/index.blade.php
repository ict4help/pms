@extends('layouts.app')

@section('title', __('PDFtoXML Converter'))

@section('content')

<x-blade-header title="PDFtoXML Converter" />

    <h1>Convert PDFs in Local Folder to XML</h1>
    <!-- <form action="{{ url('/convert-pdfs') }}" method="GET"> -->
    <form enctype="multipart/form-data" method="GET" action="{{ route('convertPdfToXml') }}">
    @csrf
    @method('GET')

        <button type="submit">Convert PDFs</button>

    </form>

</div>
@stop