@extends('layouts.admin')

@section('title', 'تنظیمات')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        <!-- Left side START -->
        @include('admin.settings.tabs')
        <!-- Left side END -->

        <!-- Right side START -->
        <div class="col-xl-9">

            <!-- Tab Content START -->
            <div class="tab-content">

                <!-- Personal Information content START -->
                @include('admin.settings.website')
                <!-- Personal Information content END -->

                <!-- Social Settings content START -->
                @include('admin.settings.socials')
                <!-- Social Settings content END -->

                <!-- Email Settings content START -->
                @include('admin.settings.email')
                <!-- Tab Content END -->

                <!-- Gateway Settings content START -->
                @include('admin.settings.gateway')
                <!-- Tab Content END -->

            </div>
            <!-- Right side END -->
        </div> <!-- Row END -->
    </div>

    @php
        $activeTab = old('active_tab') ?? request('tab');
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabId = "{{ $activeTab }}";
            if (tabId) {
                const trigger = document.querySelector(`[data-bs-toggle="tab"][href="#${tabId}"]`);
                if (trigger) {
                    new bootstrap.Tab(trigger).show();
                }
            }
        });
    </script>

@endsection
