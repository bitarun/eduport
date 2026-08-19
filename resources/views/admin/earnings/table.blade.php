<div class="card bg-transparent border">

    <!-- Card header START -->
    <div class="card-header bg-light border-bottom">
        <h5 class="mb-0">تاریخچه فاکتور</h5>
    </div>
    <!-- Card header END -->

    <!-- Card body START -->
    <div class="card-body pb-0">
        <!-- Table START -->
        <div class="table-responsive border-0">
            <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                <!-- Table head -->
                <thead>
                <tr>
                    <th scope="col" class="border-0 rounded-start">شناسه فاکتور</th>
                    <th scope="col" class="border-0">دوره</th>
                    <th scope="col" class="border-0">کاربر</th>
                    <th scope="col" class="border-0">تاریخ</th>
                    <th scope="col" class="border-0">مبلغ</th>
                    <th scope="col" class="border-0">وضعیت</th>
                    <th scope="col" class="border-0 rounded-end">عملیات</th>
                </tr>
                </thead>

                <!-- Table body START -->
                <tbody>

                @forelse($orders as $order)
                    <!-- Table row -->
                    <tr>
                        <!-- Table data -->
                        <td>{{ \Illuminate\Support\Str::after($order->tracking_code, 'ORD-') }}#</td>

                        <!-- Table data -->
                        <td>
                            @foreach($order->items as $item)
                                <h6 class="table-responsive-title mb-0 fw-normal">{{ $item->course_title }}</h6>
                            @endforeach
                        </td>

                        <!-- Table data -->
                        <td>{{ $order->user->email }}</td>

                        <!-- Table data -->
                        <td>{{ jalaliDateFormatA($order->created_at) }}</td>

                        <!-- Table data -->
                        <td>{{ number_format($order->final_amount / 10) }} تومان</td>

                        <!-- Table data -->
                        <td>
                            <div class="badge bg-{{ $order->status_fa['color'] }} bg-opacity-10
                            text-{{ $order->status_fa['color'] }}">{{ $order->status_fa['text'] }}
                            </div>
                        </td>

                        <!-- Table data -->
                        <td>
                            <a href="#" class="btn btn-primary-soft btn-round me-1 mb-1 mb-md-0"
                               data-bs-toggle="tooltip" data-bs-placement="top" title=""
                               data-bs-original-title="دانلود"
                               aria-label="Download">
                                <i class="bi bi-download"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <div class="text-center alert alert-info">هنوز خریدی انجام نشده‌است !</div>
                    </tr>
                @endforelse

                </tbody>
                <!-- Table body END -->
            </table>
        </div>
        <!-- Table END -->
    </div>
    <!-- Card body END -->

    {{ $orders->links('pagination::bootstrap-5') }}

</div>
