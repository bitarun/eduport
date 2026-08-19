<div class="col-12">
    <div class="d-sm-flex justify-content-sm-between align-items-center">
        <!-- Avatar detail -->
        <div class="d-flex align-items-center">
            <!-- Avatar image -->
            <div class="avatar avatar-lg">
                <img class="avatar-img rounded-circle" src="{{ Vite::asset('resources/assets/images/avatar/05.jpg') }}"
                     alt="avatar">
            </div>
            <div class="ms-3">
                <h6 class="mb-0"><a href="#">{{ $course->teacher->name }}</a></h6>
                <p class="mb-0 small">{{ $course->teacher->degree }}</p>
            </div>
        </div>

        <!-- Button -->
        <div class="d-flex mt-2 mt-sm-0">
            <a class="btn btn-danger-soft btn-sm mb-0" href="#">دنبال کردن</a>
            <!-- Share button with dropdown -->
            <div class="dropdown ms-2">
                <a href="#" class="btn btn-sm mb-0 btn-info-soft small" role="button"
                   id="dropdownShare" data-bs-toggle="dropdown" aria-expanded="false">
                    اشتراک گذاری
                </a>
                <!-- dropdown button -->
                <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded"
                    aria-labelledby="dropdownShare">
                    <li><a class="dropdown-item" href="#"><i
                                class="fab fa-twitter-square me-2"></i>Twitter</a></li>
                    <li><a class="dropdown-item" href="#"><i
                                class="fab fa-facebook-square me-2"></i>Facebook</a></li>
                    <li><a class="dropdown-item" href="#"><i
                                class="fab fa-linkedin me-2"></i>LinkedIn</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-copy me-2"></i>کپی
                            لینک</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
