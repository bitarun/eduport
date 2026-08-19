<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use App\Services\PaymentService;

class InvoiceController extends Controller
{
    protected OrderService $orderService;
    protected PaymentService $paymentService;

    public function __construct(OrderService $orderService, PaymentService $paymentService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
    }

    public function show(string $trackingCode)
    {
        $order = $this->orderService->getByTrackingCode($trackingCode);
        $payment = $this->paymentService->getPaidByOrderId($order->id);

        if (!$order) {
            abort(404, 'سفارشی با این کد رهگیری یافت نشد !');
        }

        if ($order->user_id !== auth()->id()) {
            abort(403, 'این سفارش متلق به شما نمی‌باشد !');
        }

        return view('front.invoice.show', compact('order', 'payment'));
    }
}
