<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentService
{
    public function createForOrder($paymentDTO): Payment
    {
        return $this->store($paymentDTO);
    }

    public function updateTransactionId(int $paymentId, string $transactionId): void
    {
        Payment::query()->where('id', $paymentId)->update([
            'transaction_id' => $transactionId,
        ]);
    }

    public function markFailed(int $paymentId, string $message): void
    {
        Payment::query()->where('id', $paymentId)->update([
            'status' => 'failed',
            'description' => $message,
        ]);
    }

    public function updateAsPaid(Payment $payment, array $verifyResponse): void
    {
        $payment->update([
            'status' => 'success',
            'ref_num' => $verifyResponse['refNumber'],
            'card_number' => $verifyResponse['cardNumber'],
            'paid_at' => $verifyResponse['paidAt'],
            'description' => $verifyResponse['description'],
        ]);
    }

    public function getPaidByOrderId($orderId)
    {
        return Payment::query()->where('order_id', $orderId)->where('status', 'success')->firstOrFail();
    }

    private function store($paymentDTO): Payment
    {
        return Payment::query()->create([
            'order_id' => $paymentDTO->orderId,
            'gateway' => 'zibal',
            'amount' => $paymentDTO->amount,
            'description' => $paymentDTO->description,
        ]);
    }
}
