<div class="col-lg-4">
    <!-- Card total START -->
    <div class="card card-body p-4 shadow">
        <!-- Title -->
        <h4 class="mb-3 fs-5">صورت حساب</h4>

        <!-- Price and detail -->
        <ul class="list-group list-group-borderless mb-2">
            <li class="list-group-item px-0 d-flex justify-content-between">
                <span class="h6 fw-light mb-0">مجموع قیمت</span>
                <span
                    class="h6 fw-light mb-0 fw-bold">{{ number_format($totalCalculates['total_amount']) }} تومان</span>
            </li>
            <li class="list-group-item px-0 d-flex justify-content-between">
                <span class="h6 fw-light mb-0 text-success">مجموع تخفیف</span>
                <span class="text-success">{{ number_format($totalCalculates['total_discount']) }} تومان</span>
            </li>
            <li class="list-group-item px-0 d-flex justify-content-between">
                <span class="h5 mb-0">مبلغ قابل پرداخت برای شما</span>
                <span class="h5 mb-0">{{ number_format($totalCalculates['total_amount_payable']) }} تومان</span>
            </li>
        </ul>

        <!-- Button -->
        <div class="d-grid">
            <form action="{{ route('payment.checkout') }}" method="POST">
                @csrf
                <button class="btn btn-lg btn-success w-100" type="submit">تسویه حساب</button>
            </form>
        </div>

        <!-- Content -->
        <p class="small mb-0 mt-2 text-center">با تکمیل خرید خود، <a href="#"><strong>شرایط و قوانین
                    سایت</strong></a> را خواهید پذیرفت.</p>

    </div>
    <!-- Card total END -->
</div>
