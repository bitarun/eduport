<!-- Ticket START -->
<div class="col-xxl-4">
    <div class="card shadow h-100">
        <!-- Card header -->
        <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
            <h5 class="card-header-title">دوره های برگزار شده توسط شما</h5>
        </div>

        <!-- Card body START -->
        <div class="card-body p-4">

            @forelse($teacherCourses as $course)
                <!-- Ticket item START -->
                <div class="d-flex justify-content-between position-relative">
                    <div class="d-sm-flex">
                        <!-- Avatar -->
                        <div class="avatar avatar-md flex-shrink-0">
                            <div class="avatar-img rounded-circle bg-purple bg-opacity-10">
                                   <span class="text-purple position-absolute top-50 start-50 translate-middle fw-bold">DB
                                   </span>
                            </div>
                        </div>
                        <!-- Info -->
                        <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                            <h6 class="mb-0 fw-normal">
                                <a href="#" class="stretched-link">{{ $course->teacher->name }}</a>
                            </h6>
                            <p class="mb-0">{{ $course->title }}</p>
                            <span class="small">{{ humanReadableDate($course->created_at) }}</span>
                        </div>
                    </div>
                </div>
                <!-- Ticket item END -->

                <hr><!-- Divider -->
            @empty
                <div class="alert alert-warning">شما هنوز دوره‌ای برگزار نکرده‌اید.</div>
            @endforelse

        </div>
        <!-- Card body END -->
    </div>
</div>
<!-- Ticket END -->
