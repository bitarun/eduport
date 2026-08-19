<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function add(Course $course): string
    {
        if (Auth::check()) {
            return $this->addForUser($course);
        }
        return $this->addForGuest($course);
    }

    public function count(): int
    {
        if (Auth::check()) {
            return auth()->user()->activeCart?->items()->count() ?? 0;
        }
        return count(Session::get('cart', []));
    }

    public function get()
    {
        if (Auth::check()) {
            $courses = auth()->user()
                ->activeCart?->courses()
                ->select('courses.id', 'courses.title', 'courses.slug', 'courses.thumbnail',
                    'courses.price', 'courses.discount', 'courses.has_discount')
                ->get() ?? collect();

            return $courses->map(function ($course) {
                $course->price_difference = $this->getPriceDifference($course->id, $course->pivot->price);
                return $course;
            });
        } else {
            $cartSession = Session::get('cart', []);

            if (empty($cartSession)) return collect();

            $courseIDs = collect($cartSession)->pluck('course_id');

            $courses = Course::whereIn('id', $courseIDs)
                ->select('id', 'title', 'slug', 'thumbnail', 'price', 'discount', 'has_discount')
                ->get();

            return $courses->each(function ($course) use ($cartSession) {
                $course->price_difference = $this->getPriceDifference($course->id, $cartSession[$course->id]['price']);
            });
        }
    }

    public function mergeCart(): void
    {
        $sessionItems = Session::get('cart', []);

        if (empty($sessionItems) || !auth()->check()) {
            return;
        }

        $cart = auth()->user()->activeCart()->firstOrCreate([]);

        foreach ($sessionItems as $item) {

            $course = Course::find($item['course_id']);
            $itemExists = $cart->items()->where('course_id', $course->id)->exists();

            if ($itemExists) {
                continue;
            }

            $cart->items()->create([
                'course_id' => $course->id,
                'price' => $course->price,
            ]);
        }

        Session::forget('cart');
    }

    public function calculateTotals(): array
    {
        $cartItems = $this->get();
        $totalAmount = $cartItems->sum(fn($item) => $item->price);
        $totalDiscount = $cartItems->sum(fn($item) => $item->discount_amount);
        $totalAmountPayable = $cartItems->sum(fn($item) => $item->final_price);

        return [
            'total_amount' => $totalAmount,
            'total_discount' => $totalDiscount,
            'total_amount_payable' => $totalAmountPayable,
        ];
    }

    public function destroy(): void
    {
        auth()->user()->carts()->each(function ($cart) {
            $cart->items()->delete();
            $cart->delete();
        });
    }

    private function getPriceDifference($courseID, $cartPrice): int
    {
        $course = Course::findOrFail($courseID);
        return $course->price - $cartPrice;
    }

    private function addForUser($course): string
    {
        $user = auth()->user();

        $cart = $user->activeCart()->firstOrCreate([]);

        $itemExists = $cart->items()->where('course_id', $course->id)->exists();

        if ($itemExists) {
            return 'already_exists';
        }

        $item = $cart->items()->Create([
            'course_id' => $course->id,
            'price' => $course->price,
        ]);

        return 'added';
    }

    private function addForGuest($course): string
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$course->id])) {
            return 'already_exists';
        }

        $cart[$course->id] = [
            'course_id' => $course->id,
            'price' => $course->price,
        ];

        Session::put('cart', $cart);
        return 'added';
    }
}
