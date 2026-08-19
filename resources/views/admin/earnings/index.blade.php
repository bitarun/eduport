@extends('layouts.admin')

@section('title', 'درآمدها')

@section('content')

    @include('admin.earnings.stats')

    <!-- All review table START -->
    @include('admin.earnings.table')
    <!-- All review table END -->

@endsection
