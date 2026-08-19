<?php


namespace App\DTOs;

use InvalidArgumentException;

readonly class CreateOrderDTO
{
    public function __construct(
        public int    $userId,
        public int    $subtotal,
        public int    $discount,
        public int    $finalAmount,
        public string $description,
        public string $cartHash,
        public array  $items,
    )
    {
        if (empty($this->items)) {
            throw new InvalidArgumentException('سبد خرید شما خالی است!');
        }

        if ($this->subtotal < 0) {
            throw new InvalidArgumentException('مبلغ اولیه سفارش نمی‌تواند منفی باشد!');
        }

        if ($this->discount < 0) {
            throw new InvalidArgumentException('مقدار تخفیف نمی‌تواند منفی باشد!');
        }

        if ($this->finalAmount < 0) {
            throw new InvalidArgumentException('مبلغ نهایی سفارش نمی‌تواند منفی باشد!');
        }
    }

    public static function fromCartItems(int $userId, $cartItems): self
    {
        $items = [];

        foreach ($cartItems as $course) {

            $items[] = [
                'course_id'        => $course->id,
                'course_title'     => $course->title,
                'raw_price'        => $course->price,
                'discount_amount'  => $course->discount_amount,
                'final_price'      => $course->final_price,
            ];
        }

        $subtotal = collect($items)->sum('raw_price') * 10;
        $discount = collect($items)->sum('discount_amount') * 10;
        $finalAmount = collect($items)->sum('final_price') * 10;

        $hashBase = collect($items)
            ->sortBy('course_id')
            ->map(fn ($i) => $i['course_id'] . ':' . $i['final_price'])
            ->implode('|');

        $cartHash = hash('sha256', $hashBase);

        return new self(
            userId: $userId,
            subtotal: $subtotal,
            discount: $discount,
            finalAmount: $finalAmount,
            description: 'خرید ' . count($items) . ' دوره آموزشی',
            cartHash: $cartHash,
            items: $items,
        );
    }
}


/*
namespace App\DTOs;

use http\Exception\InvalidArgumentException;

readonly class CreateOrderDTO
{
    public function __construct(
        public int    $userId,
        public int    $totalAmount,
        public array  $items,
        public string $description,
    )
    {
        if (empty($this->items)) {
            throw new InvalidArgumentException('سفارش شما باید حداقل دارای یک آیتم باشد!');
        }
        if ($this->totalAmount < 0) {
            throw new InvalidArgumentException('مبلغ کل سفارش نمی‌تواند منفی باشد!');
        }
    }

    public static function fromCartItems(int $userId, $cartItems)
    {
        $items = [];

        foreach ($cartItems as $item) {
            $items[] = [
                'course_id' => $item->course->id,
                'course_title' => $item->course->title,
                'course_price' => $item->course->price,
            ];
        }
        $totalAmount = collect($items)->sum('course_price') * 10;

        return new self(
            userId: $userId,
            totalAmount: $totalAmount,
            items: $items,
            description: 'خرید ' . count($items) . ' دوره آموزشی',
        );
    }
}*/
