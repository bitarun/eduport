<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FinanceService;
use App\Services\OrderService;

class EarningController extends Controller
{
    protected FinanceService $financeService;
    protected OrderService $orderService;

    public function __construct(FinanceService $financeService, OrderService $orderService)
    {
        $this->financeService = $financeService;
        $this->orderService = $orderService;
    }

    public function index()
    {
        $stats = $this->financeService->earningStats();
        $orders = $this->orderService->allWithItems();
        return view('admin.earnings.index', compact('stats', 'orders'));
    }
}
