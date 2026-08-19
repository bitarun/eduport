<!-- Add Course button START -->
<div class="row mb-3">
    <div class="col-12 d-flex justify-content-end">
        <a href="{{ route('admin.courses.create') }}" class="btn btn-sm btn-primary mb-0">
            افزودن دوره
        </a>
    </div>
</div>
<!-- Add Course button END -->

<!-- Course boxes START -->
<div class="row g-4 mb-4">

    <!-- Course item -->
    <div class="col-sm-6 col-lg-4">
        <div class="text-center p-4 bg-primary bg-opacity-10 border border-primary rounded-3">
            <h6>دوره‌ها</h6>
            <h2 class="mb-0 fs-1 text-primary">{{ $coursesCount }}</h2>
        </div>
    </div>

    <!-- Course item -->
    <div class="col-sm-6 col-lg-4">
        <div class="text-center p-4 bg-success bg-opacity-10 border border-success rounded-3">
            <h6>دوره‌های فعال</h6>
            <h2 class="mb-0 fs-1 text-success">{{ $activeCoursesCount }}</h2>
        </div>
    </div>

    <!-- Course item -->
    <div class="col-sm-6 col-lg-4">
        <div class="text-center p-4 bg-warning bg-opacity-15 border border-warning rounded-3">
            <h6>دوره‌های ویژه</h6>
            <h2 class="mb-0 fs-1 text-warning">{{ $specialCoursesCount }}</h2>
        </div>
    </div>
</div>
<!-- Course boxes END -->
