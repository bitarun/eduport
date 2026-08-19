<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $transactionId = '4' . $this->faker->numerify('###########');

        return [
            'order_id' => null,

            'amount' => 0,

            'status' => fake()->randomElement(['pending', 'failed']),

            'description' => null,

            'transaction_id' => $transactionId,

            'gateway' => 'zibal',

            'ref_num' => null,

            'paid_at' => null,

            'card_number' => null,

            //'status' => $status,
        ];
    }
}
