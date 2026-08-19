<!-- Card START -->
<div class="card bg-transparent border">

    <!-- Card header START -->
    <div class="card-header bg-light border-bottom">
        <!-- Search and select START -->
        <div class="row g-3 align-items-center justify-content-between">
            <!-- Search bar -->
            <div class="col-md-8">
                <form class="rounded position-relative">
                    <input class="form-control bg-body" type="search" placeholder="جستجوی دوره" aria-label="Search">
                    <button
                        class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                        type="submit">
                        <i class="fas fa-search fs-6 "></i>
                    </button>
                </form>
            </div>

            <!-- Select option -->
            <div class="col-md-3">
                <!-- Short by filter -->
                <form>
                    <select class="form-select js-choice border-0 z-index-9" aria-label=".form-select-sm">
                        <option value="">مرتب سازی</option>
                        <option>جدیدترین</option>
                        <option>قدیمی ترین</option>
                        <option>تایید شده</option>
                        <option>رد شده</option>
                    </select>
                </form>
            </div>
        </div>
        <!-- Search and select END -->
    </div>
    <!-- Card header END -->

    <!-- Card body START -->
    <div class="card-body">
        <!-- Course table START -->
        <div class="table-responsive border-0 rounded-3">
            <!-- Table START -->
            <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                <!-- Table head -->
                <thead>
                <tr>
                    <th scope="col" class="border-0 rounded-start">نام دوره</th>
                    <th scope="col" class="border-0">نام مدرس</th>
                    <th scope="col" class="border-0">تاریخ انتشار</th>
                    <th scope="col" class="border-0">نوع</th>
                    <th scope="col" class="border-0">قیمت</th>
                    <th scope="col" class="border-0">وضعیت</th>
                    <th scope="col" class="border-0 rounded-end">عملیات</th>
                </tr>
                </thead>

                <!-- Table body START -->
                <tbody>

                @forelse($courses as $course)

                    <!-- Table row -->
                    <tr>
                        <!-- Table data -->
                        <td>
                            <div class="d-flex align-items-center position-relative">
                                <!-- Image -->
                                <div class="w-60px">
                                    <img src="{{ asset('resources/assets/images/courses/4by3/08.jpg') }}"
                                         class="rounded" alt="">
                                </div>
                                <!-- Title -->
                                <h6 class="table-responsive-title mb-0 ms-2">
                                    <a href="{{ route('course.show', $course) }}" class="stretched-link">{{ $course->title
                                    }}</a>
                                </h6>
                            </div>
                        </td>

                        <!-- Table data -->
                        <td>
                            <div class="d-flex align-items-center mb-3">
                                <!-- Avatar -->
                                <div class="avatar avatar-xs flex-shrink-0">
                                    <img class="avatar-img rounded-circle"
                                         src="{{ get_avatar($course->teacher->avatar) }}"
                                         alt="avatar">
                                </div>
                                <!-- Info -->
                                <div class="ms-2">
                                    <h6 class="mb-0 fw-light">{{ $course->teacher->name }}</h6>
                                </div>
                            </div>
                        </td>

                        <!-- Table data -->
                        <td>{{ jalaliDateFormatA($course->created_at) }}</td>

                        <!-- Table data -->

                        <td><span class="badge text-bg-{{ $course->level_fa['color'] }}">{{
                            $course->level_fa['text'] }}</span></td>

                        <!-- Table data -->
                        <td>{{ number_format($course->price) }}</td>

                        <!-- Table data -->
                        <td><span class="badge bg-{{ $course->status ? 'success' : 'warning' }}
                        bg-opacity-15 text-{{ $course->status ? 'success' : 'warning' }}">
                                {{ $course->status ? 'زنده' : 'معلق' }}
                            </span></td>

                        <!-- Table data -->
                        <td id="course-actions-{{ $course->id }}">
                            @if(!$course->status)

                                <button class="btn btn-sm btn-success-soft me-1 mb-1 mb-md-0
                                approve-course" data-id="{{ $course->id }}">تایید
                                </button>
                                <button class="btn btn-sm btn-secondary-soft mb-0 delete-course"
                                        data-id="{{ $course->id }}">رد
                                </button>

                            @else

                                <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-dark me-1 mb-1
                                mb-md-0">ویرایش</a>
                                <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-sm btn-orange-soft me-1
                                mb-1 mb-md-0">افزودن
                                    جلسات</a>
                                <button class="btn btn-sm btn-danger me-1 mb-1 delete-course mb-md-0"
                                        data-id="{{ $course->id }}">حذف
                                </button>

                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td>
                            <div class="alert alert-purple">
                                تاکنون دوره‌ای ایجاد نشده‌است. شما میتوانید از طریق دکمه "افزودن دوره" اولین دوره را
                                ایجاد نمائید.
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
                <!-- Table body END -->
            </table>
            <!-- Table END -->
        </div>
        <!-- Course table END -->
    </div>
    <!-- Card body END -->

    <!-- Card footer START -->
    <div class="card-footer bg-transparent pt-0">

    </div>
    <!-- Card footer END -->
</div>
<!-- Card END -->
