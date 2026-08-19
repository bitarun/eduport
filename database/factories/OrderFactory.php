<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $finalAmount = $this->faker->numberBetween(50, 10000) * 10000;

        $maxDiscount = (int)($finalAmount * 0.6 / 1000) * 1000;
        $discount = $maxDiscount > 0
            ? $this->faker->numberBetween(0, $maxDiscount / 1000) * 1000
            : 0;

        $subtotal = $finalAmount + $discount;

        $createdAt = $this->faker->dateTimeBetween('-6 months', 'now');

        return [
            'user_id' => User::query()->inRandomOrder()->value('id'),

            'subtotal' => $subtotal,
            'discount' => $discount,
            'final_amount' => $finalAmount,

            'status' => $this->faker->randomElement([
                'pending',
                'pending',
                'pending',
                'paid',
                'paid',
                'paid',
                'paid',
                'paid',
                'failed',
                'canceled'
            ]),

            'description' => fake()->realText(80),

            'tracking_code' => 'ORD-' . strtoupper(Str::random(12)),

            'cart_hash' => null,

            'created_at' => $createdAt,
            'updated_at' => $this->faker->dateTimeBetween($createdAt, 'now'),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function ($order) {
            OrderItem::factory()
                ->count(rand(1, 3))
                ->create([
                    'order_id' => $order->id,
                ]);

            $cardNumber =
                $this->faker->numerify('######') .
                '******' .
                $this->faker->numerify('####');

            $createdAt = fake()->dateTimeBetween($order->created_at, 'now');
            $updatedAt = fake()->randomElement([fake()->dateTimeBetween($createdAt, 'now'), $createdAt, $createdAt,
                $createdAt]);

            if ($order->status === 'paid') {
                Payment::factory()
                    ->create([
                        'order_id' => $order->id,
                        'amount' => $order->final_amount,
                        'description' => $order->description,
                        'status' => 'success',
                        'card_number' => $cardNumber,
                        'created_at' => $createdAt,
                        'updated_at' => $updatedAt,
                        'paid_at' => fake()->dateTimeBetween($updatedAt, 'now'),
                    ]);
            } else {
                Payment::factory()
                    ->count(rand(1, 2))
                    ->create([
                        'order_id' => $order->id,
                        'amount' => $order->final_amount,
                        'description' => $order->description,
                        'created_at' => $createdAt,
                        'updated_at' => $updatedAt,
                    ]);
            }
        });
    }
}
