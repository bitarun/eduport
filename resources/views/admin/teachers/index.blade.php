@extends('layouts.admin')
@section('title', 'لیست مدرس')
@section('content')

    @if(!$deleted)

        <!-- Add Course button START -->
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-end">
                <button
                    type="button" class="btn btn-sm btn-primary mb-0"
                    data-bs-toggle="modal" id="addTeacherButton"
                    data-bs-target="#addInstructorModal">
                    افزودن مدرس
                </button>
            </div>

            <div class="col-12 d-flex justify-content-start">
                <a href="{{ route('admin.teachers.deleted') }}" class="btn btn-sm btn-warning mb-0">
                    حذف شده‌ها
                </a>
            </div>
        </div>


        <script>
            window.avatarPath = "{{ asset('uploads/images/avatars') }}";
        </script>

        <!-- Add Course button END -->

        <!-- Card START -->
        <div class="card bg-transparent">

            @include('admin.teachers.card-header')

            <!-- Card body START -->
            <div class="card-body px-0">
                <!-- Tabs content START -->
                <div class="tab-content">

                    @include('admin.teachers.grid-view')
                    @include('admin.teachers.list-view')

                </div>
                <!-- Tabs content END -->
            </div>
            <!-- Card body END -->
        </div>
        <!-- Card END -->

    @else
        @include('admin.teachers.deleted')
    @endif

    @include('admin.teachers.create-modal')

@endsection
