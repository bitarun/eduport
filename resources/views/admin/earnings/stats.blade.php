<div class="row g-4 mb-4">
    <!-- Earning item -->
    <div class="col-sm-6 col-lg-4">
        <div class="p-4 bg-primary bg-opacity-10 rounded-3">
            <h6>فروش این ماه</h6>
            <h2 class="mb-0 fs-4 text-primary">{{ number_format($stats['this_month_sales']) }} تومان</h2>
        </div>
    </div>

    <!-- Earning item -->
    <div class="col-sm-6 col-lg-4">
        <div class="p-4 bg-purple bg-opacity-10 rounded-3">
            <h6>در انتظار پرداخت
                <a tabindex="0" class="h6 mb-0" role="button" data-bs-toggle="popover" data-bs-trigger="focus"
                   data-bs-placement="top" data-bs-content="با احتساب مالیات" data-bs-original-title=""
                   title="">
                    <i class="bi bi-info-circle-fill small"></i>
                </a>
            </h6>
            <h2 class="mb-0 fs-4 text-purple">{{ number_format($stats['this_month_pending']) }} تومان</h2>
        </div>
    </div>

    <!-- Earning item -->
    <div class="col-sm-6 col-lg-4">
        <div class="p-4 bg-orange bg-opacity-10 rounded-3">
            <h6>درآمدهای امروز</h6>
            <h2 class="mb-0 fs-4 text-orange">{{ number_format($stats['today_sales']) }} تومان</h2>
        </div>
    </div>
</div> <!-- Row END -->
