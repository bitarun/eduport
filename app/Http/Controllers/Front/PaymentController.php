<?php

namespace App\Http\Controllers\Front;

use App\DTOs\PaymentRequestDTO;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Notifications\OrderPaidNotification;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\ZibalService;
use DomainException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\notify;

class PaymentController extends Controller
{
    protected OrderService $orderService;
    protected PaymentService $paymentService;
    protected ZibalService $zibalService;
    protected CartService $cartService;

    public function __construct(OrderService $orderService, PaymentService $paymentService, ZibalService $zibalService, CartService $cartService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
        $this->zibalService = $zibalService;
        $this->cartService = $cartService;
    }

    public function checkout()
    {
        try {
            $result = DB::transaction(function () {
                $order = $this->orderService->createCartOrder();

                $paymentDTO = PaymentRequestDTO::fromOrder($order);

                $payment = $this->paymentService->createForOrder($paymentDTO);

                return compact('payment', 'paymentDTO');
            });

            $payment = $result['payment'];
            $paymentDTO = $result['paymentDTO'];

            $response = $this->zibalService->request($paymentDTO);

            if ($response['result'] !== 100) {
                $this->paymentService->markFailed(
                    $payment->id,
                    $response['error_text']
                );

                return toast_redirect(
                    'cart.index',
                    $response['error_text'],
                    'danger'
                );
            }

            $this->paymentService->updateTransactionId($payment->id, $response['trackId']);
            return redirect()->to('https://gateway.zibal.ir/start/' . $response['trackId']);

        } catch (\Exception $e) {
            return toast_redirect('back', $e->getMessage(), 'danger');
        } catch (\Throwable $e) {
            report($e);
            return toast_redirect('back', 'خطایی در شروع فرآیند پرداخت رخ داد.', 'danger');
        }
    }

    /**
     * @throws \Throwable
     * @throws ConnectionException
     */
    public function callback(Request $request)
    {
        $trackId = $request->input('trackId');
        $success = $request->input('success');
        $orderId = $request->input('orderId');

        if (!$trackId) {
            return toast_redirect('cart.index', 'شماره پیگیری یافت نشد.', 'danger');
        }

        if ($success !== '1') {
            return $this->failPayment($trackId, $orderId, 'لغو توسط کاربر');
        }

        $payment = Payment::where('transaction_id', $trackId)->first();
        $order = Order::query()->find($orderId);

        if ($payment->status === 'success') {
            return redirect()->route('order.invoice', 'hghf')
                ->with('toast', [
                    'message' => 'این سفارش قبلاً پرداخت شده است.',
                    'type' => 'info',
                ]);
        }

        $verifyResponse = $this->zibalService->verify($trackId);

        if (!in_array($verifyResponse['result'], [100, 201])) {
            return $this->failPayment($trackId, $orderId, $verifyResponse['error_text']);
        }

        DB::transaction(function () use ($verifyResponse, $payment, $order) {
            $this->orderService->updateStatusAsPaid($order);
            $this->paymentService->updateAsPaid($payment, $verifyResponse);
            $this->orderService->createEnrollments($order);
            $this->cartService->destroy();

            $order->user->notify(new OrderPaidNotification($order));
        });

        return redirect()->route('order.invoice', $order->tracking_code)
            ->with('success', ['message' => 'پرداخت شما با موفقیت انجام شد.']);
    }

    private function failPayment($trackId, $orderId, $message)
    {
        $payment = Payment::where('transaction_id', $trackId)->first();
        $order = Order::query()->find($orderId);

        if ($payment) {
            $this->paymentService->markFailed($payment->id, $message);
        }
        if ($order) {
            $this->orderService->updateStatusAsFailed($order, $message);
        }

        return toast_redirect('cart.index', $message, 'danger');
    }

}
