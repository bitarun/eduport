<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Order;
use App\Models\Payment;
use Hekmatinasser\Verta\Facades\Verta;

class FinanceService
{
    public function earningStats(): array
    {
        $thisMonthStart = verta()->startMonth()->datetime();
        $thisMonthEnd = verta()->endMonth()->datetime();
        $todayStart = verta()->startDay()->datetime();
        $todayEnd = verta()->endDay()->datetime();

        $thisMonthSales = Order::query()->where('status', '=', 'paid')
                ->whereHas('payments', function ($query) use ($thisMonthStart, $thisMonthEnd) {
                    $query->where('status', '=', 'success')
                        ->whereBetween('paid_at', [$thisMonthStart, $thisMonthEnd]);
                })
                ->sum('final_amount') / 10;

        $thisMonthPending = Order::query()->where('status', '=', 'pending')
                ->whereBetween('created_at', [$thisMonthStart, $thisMonthEnd])
                ->sum('final_amount') / 10;

        $todaySales = Order::query()->where('status', '=', 'paid')
                ->whereHas('payments', function ($query) use ($todayStart, $todayEnd) {
                    $query->where('status', '=', 'success')
                        ->whereBetween('paid_at', [$todayStart, $todayEnd]);
                })
                ->sum('final_amount') / 10;

        return [
            'this_month_sales' => $thisMonthSales,
            'this_month_pending' => $thisMonthPending,
            'today_sales' => $todaySales,
        ];
    }

    public function dashboardStats(): object
    {
        $totalSale = Payment::query()->where('status', '=', 'success')
                ->sum('amount') / 10;

        $academyShare = (int)($totalSale * 0.6) / 10;
        $teacherShare = (int)($totalSale * 0.4) / 10;

        $coursesCount = Course::count();

        return (object)[
            'total_sale' => $totalSale,
            'academy_share' => $academyShare,
            'teacher_share' => $teacherShare,
            'courses_count' => $coursesCount,
        ];
    }

    public function monthlySalesChart()
    {
        $successPayments = Payment::query()->where('status', '=', 'success')
            ->select(['amount', 'paid_at'])
            ->get()
            ->groupBy(function ($payment) {
                return verta($payment->paid_at)->format('Y-m');
            })
        ->sortKeys();

        $dates = [];
        $sales = [];
        foreach ($successPayments as $date => $payments) {
            $monthKey = Verta::parse($date . '-01');
            $dates[] =$monthKey->format('F Y');
            $sales[] = $payments->sum('amount') / 10;
        }

        return [
            'dates' => $dates,
            'sales' => $sales,
        ];
    }
}
