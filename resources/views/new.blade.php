{{--
    🔹 Starter Page Template
    🔹 Use this as a base for creating new pages
    🔹 NEVER LINK THIS PAGE
--}}

@extends('layout.master')

@section('title', 'New Page')

{{-- Include page-specific CSS if needed --}}
@section('css')
    {{-- Example: <link href="{{ asset('css/custom.css') }}" rel="stylesheet"> --}}
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">New Page Title</h1>

    <!-- Page Content Goes Here -->
    <p>This is a starter page template. Copy this file for any new pages.</p>

</div>
@endsection

{{-- Include page-specific scripts if needed --}}
@section('script')
    {{-- Example: <script src="{{ asset('js/custom.js') }}"></script> --}}
@endsection
