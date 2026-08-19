<?php

namespace App\DTOs;

use App\Models\Order;
use InvalidArgumentException;

readonly class PaymentRequestDTO
{
    public function __construct(
        public int     $orderId,
        public int     $amount,
        public string  $description,
    )
    {
        if (empty($this->orderId)) {
            throw new InvalidArgumentException('شناسه پرداخت الزامی است.');
        }

        if ($this->amount < 10000) {
            throw new InvalidArgumentException('مبلغ سفارش نمی‌تواند زیر ۱۰,۰۰۰ ریال باشد!');
        }
    }

    public static function fromOrder(Order $order): PaymentRequestDTO
    {
        return new self(
            orderId: $order->id,
            amount: $order->final_amount,
            description: $order->description,
        );
    }
}
