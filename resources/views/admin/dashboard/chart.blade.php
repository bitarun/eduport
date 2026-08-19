<!-- Chart START -->
<div class="col-xxl-8">
    <div class="card shadow h-100">

        <!-- Card header -->
        <div class="card-header p-4 border-bottom">
            <h5 class="card-header-title">آمار فروش</h5>
        </div>

        <!-- Card body -->
        <div class="card-body">

            <!-- Apex chart -->
            <div id="ChartPayout"></div>

            <script>
                window.monthlySalesData = {
                    dates: @json($chartData['dates']),
                    sales: @json($chartData['sales']),
                };
            </script>
        </div>
    </div>
</div>
<!-- Chart END -->
