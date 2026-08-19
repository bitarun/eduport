<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $course = Course::query()->inRandomOrder()->first();

        return [
            'order_id' => Order::query()->inRandomOrder()->value('id'),
            'course_id' => $course->id,
            'course_title' => $course->title,
            'price' => $course->price,
        ];
    }
}
