<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\CartService;
use Illuminate\Http\Request;
use function Laravel\Prompts\select;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cartItems = $this->cartService->get();
        $totalCalculates = $this->cartService->calculateTotals();

        return view('front.cart.index', compact('cartItems', 'totalCalculates'));
    }

    public function add(Request $request)
    {
        $data = $this->validateData($request);

        $course = $this->getCourse($data['course_id']);

        $result = $this->cartService->add($course);

        if ($result === 'added') {
            return response_toast_success('دوره "' . $course->title . '" به سبد خرید شما اضافه شد.', ['count' =>
                $this->count()]);
        }
        return response()->json([
            'message' => 'این دوره آموزشی از قبل در سبد خرید شما موجود است.',
            'type' => 'info',
        ]);
    }

    public function count()
    {
        return $this->cartService->count();
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
        ]);
    }

    private function getCourse($courseID)
    {
        return Course::select('id', 'price', 'title')->findOrFail($courseID);
    }
}
