<!-- Tabs content item START -->
<div class="tab-pane fade show active" id="nav-preview-tab-1">
    <div class="row g-4" id="grid-item-container">

        @forelse($teachers as $teacher)

            <!-- Card item START -->
            <div class="col-md-6 col-xxl-4 teacher-item teacher-container-{{ $teacher->id }}"
                 data-teacher-id="{{ $teacher->id }}">
                <div class="card bg-transparent border h-100">
                    <!-- Card header -->
                    <div
                        class="card-header bg-transparent border-bottom d-flex align-items-sm-center
                        justify-content-between">
                        <div class="d-sm-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar avatar-md flex-shrink-0">
                                <img class="avatar-img rounded-circle"
                                     src="{{ get_avatar($teacher->avatar) }}"
                                     alt="avatar">
                            </div>

                            {{--TODO gravatar--}}
                            {{--<div class="avatar avatar-md flex-shrink-0">
                                <img class="avatar-img rounded-circle"
                                     src="{{ get_gravatar_image($teacher->email) }}""
                                     alt="avatar">
                            </div>--}}
                            <!-- Info -->
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h5 class="mb-0"><a class="teacher-name" href="#">{{ $teacher->name }}</a></h5>
                                <p class="mb-0 smal teacher-degreel">{{ $teacher->degree }}</p>
                            </div>
                        </div>

                        <!-- Edit dropdown -->
                        <div class="dropdown">
                            <a href="#" class="btn btn-sm btn-light btn-round small mb-0" role="button"
                               id="dropdownShare1" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots fa-fw"></i>
                            </a>
                            <!-- dropdown button -->
                            <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded"
                                aria-labelledby="dropdownShare1">
                                <li><a class="dropdown-item edit-teacher" href="#" data-id="{{ $teacher->id }}"><i
                                            class="bi bi-pencil-square fa-fw me-2"></i>ویرایش</a></li>
                                <li><a class="dropdown-item soft-delete-icon" href="#" data-id="{{ $teacher->id }}"><i
                                            class="bi bi-trash fa-fw me-2"></i>حذف موقت</a></li>
                                <li><a class="dropdown-item force-delete-icon" data-id="{{ $teacher->id }}" href="#"><i
                                            class="bi bi-x-circle
                                fa-fw me-2"></i>حذف دائم</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Total students -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div
                                    class="icon-md bg-orange bg-opacity-10 text-orange rounded-circle flex-shrink-0">
                                    <i class="fas fa-user-graduate fa-fw"></i></div>
                                <h6 class="mb-0 ms-2 fw-light">دانشجویان</h6>
                            </div>
                            <span class="mb-0 fw-bold">0</span>
                        </div>

                        <!-- Total courses -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div
                                    class="icon-md bg-purple bg-opacity-10 text-purple rounded-circle flex-shrink-0">
                                    <i class="fas fa-book fa-fw"></i></div>
                                <h6 class="mb-0 ms-2 fw-light">دوره ها</h6>
                            </div>
                            <span class="mb-0 fw-bold">0</span>
                        </div>
                    </div>

                    <!-- Card footer -->
                    <div class="card-footer bg-transparent border-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <!-- Rating star -->
                            <ul class="list-inline mb-0">
                                <li class="list-inline-item me-0 small"><i
                                        class="fas fa-star text-warning"></i></li>
                                <li class="list-inline-item me-0 small"><i
                                        class="fas fa-star text-warning"></i></li>
                                <li class="list-inline-item me-0 small"><i
                                        class="fas fa-star text-warning"></i></li>
                                <li class="list-inline-item me-0 small"><i
                                        class="fas fa-star text-warning"></i></li>
                                <li class="list-inline-item me-0 small"><i
                                        class="far fa-star text-warning"></i></li>
                            </ul>
                            <!-- Message button -->
                            <a href="#" class="btn btn-link text-body p-0 mb-0" data-bs-toggle="tooltip"
                               data-bs-placement="top" title="" data-bs-original-title="Message"
                               aria-label="Message">
                                <i class="bi bi-envelope-fill"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card item END -->

        @empty
            <div class="alert alert-primary">هنوز مدرسی ثبت نشده‌است. با استفاده از دکمه "افزودن مدرس" مدرس جدیدی ثبت
                کنید.
            </div>
        @endforelse

    </div> <!-- Row END -->
</div>
<!-- Tabs content item END -->
