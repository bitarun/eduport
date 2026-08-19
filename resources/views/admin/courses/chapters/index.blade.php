@extends('layouts.admin')
@section('content')

    <!-- =======================
    Page Banner START -->
    <section class="py-0 bg-blue h-100px align-items-center d-flex h-200px rounded-0"
             style="background:url({{ asset('resources/assets/images/pattern/04.png') }}) no-repeat center center; background-size:cover;">
        <!-- Main banner background image -->
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <!-- Title -->
                    <h1 class="text-white">افزودن جلسات دوره ی "{{ $course->title }}"</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- =======================
    Page Banner END -->

    <!-- =======================
    Steps START -->
    <section>
        <div class="container">
            <div class="card bg-transparent border rounded-3 mb-5 p-6">
                <!-- Title -->
                <h4 class="ff-vb fs-5">جلسات دوره</h4>

                <hr> <!-- Divider -->

                <div class="row">
                    <!-- Add lecture Modal button -->
                    <div class="d-sm-flex justify-content-sm-between align-items-center mb-3">
                        <h5 class="mb-2 mb-sm-0">سرفصل‌ها</h5>

                        <a href="#" class="btn btn-sm btn-primary-soft mb-0 add-chapter-btn" data-bs-toggle="modal"
                           data-bs-target="#addChapter">
                            <i class="bi bi-plus-circle me-2"></i>
                            افزودن سرفصل جدید
                        </a>
                    </div>
                    <!-- Edit lecture START -->
                    <div class="accordion accordion-icon accordion-bg-light" id="accordionExample">

                        @forelse($course->chapters as $chapter)
                            <div class="accordion-item mb-3" id="chapter-selector-{{ $chapter->id }}"
                                 data-order="{{ $chapter->order  }}">
                                <h6 class="accordion-header d-flex align-items-center justify-content-between"
                                    id="heading-{{ $chapter->id }}">

                                    <div class="d-flex align-items-center gap-2 flex-grow-1">

                                        <span class="move-handle text-muted">
                                            <i class="bi bi-arrows-move"></i>
                                        </span>

                                        <button
                                            class="accordion-button chapter-title fw-bold {{ $loop->first ? '' : 'collapsed' }}"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $chapter->id }}"
                                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                                            <span class="btn btn-warning btn-round btn-sm me-2 stretched-link
                                            chapter-number position-static">{{ $loop->iteration }}</span>
                                            {{ $chapter->title }}
                                        </button>
                                    </div>

                                    <!-- دکمه ویرایش -->
                                    <button
                                        type="button"
                                        data-id="{{ $chapter->id }}"
                                        class="btn btn-sm btn-warning ms-2 edit-chapter-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#addChapter">
                                        ویرایش سرفصل
                                    </button>

                                </h6>

                                <div id="collapse-{{ $chapter->id }}"
                                     class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                     data-bs-parent="#accordionExample">
                                    <div class="accordion-body mt-3">

                                        <div class="text-center text-orange p-4 bg-orange bg-opacity-15 border
                                            border-orange rounded-3 mb-2 chapter-description">{{ $chapter->description
                                            }}</div>

                                        <!-- Video item START -->
                                        @forelse($chapter->lessons as $lesson)
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="position-relative">
                                                    <a href="#"
                                                       class="btn btn-danger-soft btn-round btn-sm mb-0 stretched-link position-static"><i
                                                            class="fas fa-play"></i></a>
                                                    <span class="ms-2 mb-0 h6 fw-light">{{ $lesson->title }}</span>
                                                </div>
                                                <!-- Edit and cancel button -->
                                                <div>
                                                    <a data-bs-toggle="modal" data-bs-target="#addTopic"
                                                       class="btn btn-sm btn-success-soft btn-round me-1 mb-1 mb-md-0"><i
                                                            class="far fa-fw fa-edit"></i></a>
                                                    <button
                                                        class="btn btn-sm btn-danger-soft btn-round mb-0"><i
                                                            class="fas fa-fw fa-times"></i></button>
                                                </div>
                                            </div>
                                            <!-- Divider -->
                                            <hr>
                                        @empty
                                            <div class="text-center text-white p-4 bg-purple bg-opacity-15 border
                                            border-purple rounded-3 mb-2">
                                                هنوز برای این سرفصل، جلسه‌ای ایجاد نشده‌است . از طریق دکمه ی " افزودن "
                                                اولین
                                                جلسه سرفصل را ایجاد نمائید.
                                            </div>
                                        @endforelse
                                        <!-- Video item END -->

                                        <!-- Add topic -->
                                        <a href="#" class="btn btn-sm btn-dark mb-0"
                                           data-bs-toggle="modal" data-bs-target="#addTopic"><i
                                                class="bi bi-plus-circle me-2"></i>افزودن</a>
                                    </div>
                                    <!-- Topic END -->
                                </div>
                            </div>
                            <!-- Item END -->
                        @empty
                            <div
                                class="text-center text-danger p-4 bg-danger bg-opacity-15 border border-danger rounded-3">
                                هنوز برای این دوره، سرفصلی ایجاد نشده‌است . از طریق دکمه ی " افزودن سرفصل جدید" اولین
                                سرفصل دوره را ایجاد نمائید.
                            </div>
                        @endforelse

                    </div>
                    <!-- Edit lecture END -->

                    <!-- Step 4 button -->
                    <div class="d-flex justify-content-between mt-3">
                        <button class="btn btn-primary next-btn mb-0" type="button">مرحله بعد</button>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @include('admin.courses.chapters.add-lesson-modal')
    @include('admin.courses.chapters.add-chapter-modal')
@endsection
