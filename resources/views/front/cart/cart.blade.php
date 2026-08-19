<div class="col-lg-8 mb-4 mb-sm-0">
    <div class="card card-body p-4 shadow">
        <!-- Alert -->
        <div
            class="alert alert-danger alert-dismissible d-flex justify-content-between align-items-center fade show py-3 pe-2"
            role="alert">
            <div>
                <span class="fs-5 me-1">🔥</span>
                این دوره ها با تخفیف محدود هستند، لطفاً<strong class="text-danger ms-1"> تا 2 روز
                    آینده </strong> تسویه حساب کنید.
            </div>
            <button type="button" class="btn btn-link mb-0 text-primary-hover text-end"
                    data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="table-responsive border-0 rounded-3">
            <!-- Table START -->
            <table class="table align-middle p-4 mb-0">
                <!-- Table head -->
                <!-- Table body START -->
                <tbody class="border-top-0">

                <!-- Table item -->
                @foreach($cartItems as $course)

                    <tr>
                        <!-- Course item -->
                        <td>
                            <div class="d-lg-flex align-items-center">
                                <!-- Image -->
                                <div class="w-100px w-md-80px mb-2 mb-md-0">
                                    <img class="rounded" alt=""
                                         src="{{ asset('storage/courses/thumbnail/' . $course->thumbnail) }}">
                                </div>
                                <!-- Title -->
                                <h6 class="mb-0 ms-lg-3 mt-2 mt-lg-0">
                                    <a href="{{ route('course.show', $course) }}">{{ $course->title }}</a>
                                </h6>
                            </div>

                            @if($course->price_difference != 0)
                                <div
                                    class="badge {{ $course->price_difference > 0 ? 'bg-danger' : 'bg-success' }}
                                    text-dark mb-0">
                                    {{ $course->price_difference > 0 ? '+' : '-' }}
                                    {{ number_format(abs($course->price_difference)) }}
                                    تومان
                                    <span class="text-dark-emphasis">
                                        {{ $course->price_difference > 0 ? 'افزایش' : 'کاهش' }}
                                    </span>
                                    قیمت، از زمان افزودن به سبد خرید
                                </div>
                            @endif
                        </td>

                        <!-- Discount item -->
                        <td class="text-center">
                            @if($course->has_discount_amount)
                                <h5 class="badge bg-primary ps-2 pe-2 mb-0" style="font-size: 17px;">{{
                                $course->discount . ' %'
                                }}</h5>
                            @endif
                        </td>

                        <td class="text-center">
                            <h5 class="text-success mb-0
                                {{ $course->has_discount_amount ? 'text-decoration-line-through' : '' }}">
                                {{ number_format($course->price) }}</h5>

                            @if($course->has_discount_amount)
                                <h5 class="text-primary-emphasis mb-0">{{ number_format($course->final_price) }}
                                    تومان</h5>
                            @endif
                        </td>

                        <!-- Action item -->
                        <td>
                            <a href="#" class="btn btn-sm btn-success-soft px-2 me-1 mb-1 mb-md-0"><i
                                    class="far fa-fw fa-edit"></i></a>
                            <button class="btn btn-sm btn-danger-soft px-2 mb-0"><i
                                    class="fas fa-fw fa-times"></i></button>
                        </td>
                    </tr>

                @endforeach

                </tbody>
            </table>
        </div>

        <!-- Coupon input and button -->
        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <div class="input-group">
                    <input class="form-control form-control " placeholder="">
                    <button type="button" class="btn btn-primary">کد تخفیف</button>
                </div>
            </div>
            <!-- Update button -->
            <div class="col-md-6 text-md-end">
                <button class="btn btn-primary mb-0" disabled>اعمال</button>
            </div>
        </div>
    </div>
</div>
