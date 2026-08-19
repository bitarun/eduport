<!-- Counter boxes START -->
<div class="row g-4 mb-4">
    <!-- Counter item -->
    <div class="col-md-6 col-xxl-3">
        <div class="card card-body bg-warning bg-opacity-15 py-5 px-4 ">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Digit -->
                <div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0 fw-bold">{{ formatNumber($stats->total_sale) }}</h2>
                        <span class="mb-0  ms-3">تومان</span>

                    </div>
                    <span class="mb-0 h6 fw-light">کل فروش</span>
                </div>
                <!-- Icon -->
                <div class="icon-lg rounded-circle bg-warning text-white mb-0"><i
                        class="fas fa-money-bill-wave fa-fw"></i></div>
            </div>
        </div>
    </div>

    <!-- Counter item -->
    <div class="col-md-6 col-xxl-3">
        <div class="card card-body bg-purple bg-opacity-10 py-5 px-3">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Digit -->
                <div>

                    <div class="d-flex justify-content-between align-items-center">

                        <h2 class="mb-0 fw-bold">{{ formatNumber($stats->academy_share) }}</h2>
                        <span class="mb-0  ms-3">تومان</span>
                    </div>
                    <span class="mb-0 h6 fw-light">سهم آکادمی</span>
                </div>
                <!-- Icon -->
                <div class="icon-lg rounded-circle bg-purple text-white mb-0"><i
                        class="fas fa-money-bill-alt fa-fw"></i></div>
            </div>
        </div>
    </div>

    <!-- Counter item -->
    <div class="col-md-6 col-xxl-3">
        <div class="card card-body bg-primary bg-opacity-10 py-5 px-3">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Digit -->
                <div>
                    <div class="d-flex justify-content-between align-items-center">

                        <h2 class="mb-0 fw-bold">{{ formatNumber($stats->teacher_share) }}</h2>
                        <span class="mb-0 ms-3">تومان</span>
                    </div>
                    <span class="mb-0 h6 fw-light">سهم مدرسین</span>

                </div>
                <!-- Icon -->
                <div class="icon-lg rounded-circle bg-primary text-white mb-0"><i
                        class="fas fa-money-bill fa-fw"></i></div>
            </div>
        </div>
    </div>

    <!-- Counter item -->
    <div class="col-md-6 col-xxl-3">
        <div class="card card-body bg-success bg-opacity-10 py-5 px-3">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Digit -->
                <div>
                    <div class="d-flex justify-content-between align-items-center">

                        <h2 class="mb-0 fw-bold">{{ number_format($stats->courses_count) }}</h2>
                    </div>
                    <span class="mb-0 h6 fw-light">تعداد دورها</span>
                </div>
                <!-- Icon -->
                <div class="icon-lg rounded-circle bg-success text-white mb-0"><i
                        class="bi bi-book fa-fw"></i></div>
            </div>
        </div>
    </div>
</div>
<!-- Counter boxes END -->
