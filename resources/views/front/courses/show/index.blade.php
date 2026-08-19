@extends('layouts.front')
@section('content')

    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================
        Page banner video START -->
        @include('front.courses.show.demo-video')
        <!-- =======================
        Page banner video END -->

        <!-- =======================
        Page content START -->
        <section class="pt-0">
            <div class="container">
                <div class="row g-lg-5">

                    <!-- Main content START -->
                    <div class="col-lg-8">
                        <div class="row g-4">
                            <!-- Course title START -->
                            @include('front.courses.show.title')
                            <!-- Course title END -->

                            <!-- Instructor detail START -->
                            @include('front.courses.show.teacher-details')
                            <!-- Instructor detail END -->

                            <!-- Course detail START -->
                            @include('front.courses.show.tabs')
                            <!-- Course detail END -->
                        </div>
                    </div>
                    <!-- Main content END -->

                    <!-- Left sidebar START -->
                    @include('front.courses.show.lessons-sidebar')
                    <!-- Left sidebar END -->

                </div><!-- Row END -->
            </div>
        </section>
        <!-- =======================
        Page content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->
    <!-- Modal START -->
    @include('front.courses.show.lesson-video-modal')
    <!-- Modal END -->

@endsection
