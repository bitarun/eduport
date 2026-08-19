@extends('layouts.admin')
@section('title', 'لیست دوره‌ها')

@section('content')

    @include('admin.courses.stats')
    @include('admin.courses.table')

@endsection
