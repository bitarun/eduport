<!-- Tabs content item START -->
<div class="tab-pane fade" id="nav-html-tab-1">
    <!-- Table START -->
    <div class="table-responsive border-0">
        <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead>
            <tr>
                <th scope="col" class="border-0 rounded-start">نام مدرس</th>
                <th scope="col" class="border-0">سِمت شغلی</th>
                <th scope="col" class="border-0">دوره ها</th>
                <th scope="col" class="border-0">هنرجویان</th>
                <th scope="col" class="border-0 rounded-end">عملیات</th>
            </tr>
            </thead>

            <!-- Table body START -->
            <tbody>

            <!-- Table row -->
            @forelse($teachers as $teacher)
                <tr data-teacher-id="{{ $teacher->id }}" class="teacher-item teacher-container-{{ $teacher->id }}">
                    <!-- Table data -->
                    <td>
                        <div class="d-flex align-items-center position-relative">
                            <!-- Image -->
                            <div class="avatar avatar-md">
                                <img src="{{ get_avatar($teacher->avatar) }}"
                                     class="rounded-circle"
                                     alt="">
                            </div>

                            {{--TODO gravatar--}}
                            {{--<div class="avatar avatar-md">
                                <img src="{{ get_gravatar_image($teacher->email) }}"
                                     class="rounded-circle"
                                     alt="">
                            </div>--}}
                            <div class="mb-0 ms-2">
                                <!-- Title -->
                                <h6 class="mb-0"><a href="#" class="stretched-link teacher-name">{{ $teacher->name }}</a></h6>
                            </div>
                        </div>
                    </td>

                    <!-- Table data -->
                    <td class="text-center text-sm-start">
                        <h6 class="mb-0 fw-normal teacher-degree">{{ $teacher->degree }}</h6>
                    </td>

                    <!-- Table data -->
                    <td>0</td>

                    <!-- Table data -->
                    <td>0</td>

                    <!-- Table data -->
                    <td>
                        <a href="#" class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0"
                           data-bs-toggle="tooltip" data-bs-placement="top" title="ارسال پیام">
                            <i class="bi bi-envelope"></i>
                        </a>
                        <a href="#"
                           class="btn btn-success-soft btn-round edit-teacher"
                           data-id="{{ $teacher->id }}">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <a class="btn btn-danger-soft btn-round mb-0 soft-delete-icon" data-bs-toggle="tooltip" data-id="{{ $teacher->id }}"
                           data-bs-placement="top" title="حذف موقت">
                            <i class="bi bi-trash"></i>
                        </a>

                        <a class="btn btn-danger-soft btn-round mb-0 force-delete-icon" data-bs-toggle="tooltip"
                                data-bs-placement="top" data-id="{{ $teacher->id }}" title="حذف دائم">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    </td>
                </tr>

                @empty
                    <div class="alert alert-primary">هنوز مدرسی ثبت نشده‌است. با استفاده از دکمه "افزودن مدرس" مدرس جدیدی ثبت کنید.</div>
                @endforelse

            </tbody>
            <!-- Table body END -->
        </table>
    </div>
    <!-- Table END -->
</div>
<!-- Tabs content item END -->
