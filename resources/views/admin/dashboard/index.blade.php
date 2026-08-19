@extends('layouts.admin')

@section('title', 'داشبورد')

@section('content')

    @include('admin.dashboard.counter')

    <!-- Chart and Ticket START -->
    <div class="row g-4 mb-4">

        @include('admin.dashboard.chart')
        @include('admin.dashboard.ticket')

    </div>
    <!-- Chart and Ticket END -->

@endsection
