<?php

namespace App\Services;

use App\DTOs\CreateOrderDTO;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * @throws \Throwable
     */
    public function createCartOrder(): Order
    {
        $cartItems = auth()->user()->activeCart->courses ?? collect();

        $orderDTO = CreateOrderDTO::fromCartItems(auth()->id(), $cartItems);

        $existingOrder = Order::query()
            ->where('user_id', $orderDTO->userId)
            ->where('status', 'pending')
            ->where('cart_hash', $orderDTO->cartHash)
            ->latest()
            ->first();

        if ($existingOrder) {
            return $existingOrder->load('items');
        }

        return $this->storeOrder($orderDTO);
    }

    public function updateStatusAsPaid(Order $order): void
    {
        $order->update([
            'status' => 'paid',
        ]);
    }

    public function updateStatusAsFailed(Order $order): void
    {
        $order->update([
            'status' => 'failed',
        ]);
    }

    public function createEnrollments(Order $order): void
    {
        foreach ($order->items as $item) {
            Enrollment::query()->firstOrCreate([
                'user_id' => $order->user_id,
                'course_id' => $item->course_id,
            ], [
                'order_id' => $item->order_id,
                'is_active' => true,
            ]);
        }
    }

    public function getByTrackingCode($trackingCode): Order
    {
        return Order::query()->where('tracking_code', '=', $trackingCode)->with(['items.course', 'user'])->firstOrFail();
    }

    public function allWithItems(): LengthAwarePaginator
    {
        return Order::with(['user', 'items'])->paginate(20);
    }

    /**
     * @throws \Throwable
     */
    private function storeOrder($orderDTO): Order
    {
        $order = Order::query()->create([
            'user_id' => $orderDTO->userId,
            'subtotal' => $orderDTO->subtotal,
            'discount' => $orderDTO->discount,
            'final_amount' => $orderDTO->finalAmount,
            'description' => $orderDTO->description,
            'tracking_code' => $this->generateTrackingCode(),
            'cart_hash' => $orderDTO->cartHash,
        ]);

        foreach ($orderDTO->items as $item) {
            OrderItem::query()->create([
                'order_id' => $order->id,
                'course_id' => $item['course_id'],
                'course_title' => $item['course_title'],
                'price' => $item['final_price'],
            ]);
        }

        return $order->load('items');
    }

    private function generateTrackingCode(): string
    {
        do {

            $code = 'ORD-' . strtoupper(Str::random(12));

        } while (Order::query()->where('tracking_code', $code)->exists());

        return $code;
    }
}
