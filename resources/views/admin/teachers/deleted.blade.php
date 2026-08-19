<div class="row mb-3">
    <div class="col-12 d-flex justify-content-end">
        <a href="{{ route('admin.teachers.index') }}" class="btn btn-sm btn-info mb-0">
            بازگشت به صفحه مدرسین
        </a>
    </div>
</div>

<div class="tab-pane" id="nav-html-tab-1">
    <!-- Table START -->
    <div class="table-responsive border-0">
        <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead>
            <tr>
                <th scope="col" class="border-0 rounded-start">نام مدرس</th>
                <th scope="col" class="border-0">ایمیل</th>
                <th scope="col" class="border-0">سِمت شغلی</th>
                <th scope="col" class="border-0">دوره ها</th>
                <th scope="col" class="border-0">هنرجویان</th>
                <th scope="col" class="border-0 rounded-end">عملیات</th>
            </tr>
            </thead>

            <!-- Table body START -->
            <tbody>

            <!-- Table row -->
            @forelse($deletedTeachers as $teacher)
                <tr class="teacher-container-{{ $teacher->id }}">
                    <!-- Table data -->
                    <td>
                        <div class="d-flex align-items-center position-relative">
                            <!-- Image -->
                            <div class="avatar avatar-md">
                                <img src="{{ asset('/uploads/images/avatars/' . $teacher->avatar) }}"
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
                                <h6 class="mb-0"><a href="#"
                                                    class="stretched-link teacher-name">{{ $teacher->name }}</a></h6>
                            </div>
                        </div>
                    </td>

                    <!-- Table data -->
                    <td class="text-center text-sm-start">
                        <h6 class="mb-0 fw-normal">{{ $teacher->email }}</h6>
                    </td>

                    <td class="text-center text-sm-start">
                        <h6 class="mb-0 fw-normal">{{ $teacher->degree }}</h6>
                    </td>

                    <!-- Table data -->
                    <td>0</td>

                    <!-- Table data -->
                    <td>0</td>

                    <!-- Table data -->
                    <td>
                        <a class="btn btn-info-soft btn-round mb-0 restore-teacher-icon" data-bs-toggle="tooltip"
                           data-bs-placement="top" data-id="{{ $teacher->id }}" title="بازیابی">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>

                        <a class="btn btn-danger-soft btn-round mb-0 force-delete-icon" data-bs-toggle="tooltip"
                           data-bs-placement="top" data-id="{{ $teacher->id }}" title="حذف دائم">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    </td>
                </tr>

            @empty
                <div class="alert alert-primary">شما مدرسی را به‌طور موقت حذف نکرده‌اید!</div>
            @endforelse

            </tbody>
            <!-- Table body END -->
        </table>
        {{ $deletedTeachers->links('pagination::bootstrap-4') }}
    </div>
    <!-- Table END -->
</div>
<!-- Tabs content item END -->
