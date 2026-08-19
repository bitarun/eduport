<?php

namespace App\Services;

use App\DTOs\PaymentRequestDTO;
use App\DTOs\PaymentResponseDTO;
use App\Models\Payment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Mockery\Exception;

class ZibalService
{
    private string $merchantId;
    private string $callbackUrl;
    private bool $isSsl;

    public function __construct()
    {
        $this->merchantId = config('gateway.zibal.merchant_id');
        $this->callbackUrl = config('gateway.zibal.callback_url');
        $this->isSsl = config('gateway.zibal.is_ssl');
    }

    /**
     * @throws \Exception
     */
    public function request(PaymentRequestDTO $paymentDTO)
    {
        try {

            $response = Http::withOptions([
                'verify' =>$this->isSsl,
            ])->timeout(30)->post('https://gateway.zibal.ir/v1/request', [
                'merchant' => $this->merchantId,
                'callbackUrl' => $this->callbackUrl,
                'amount' => $paymentDTO->amount,
                'orderId' => $paymentDTO->orderId,
                'description' => $paymentDTO->description,
            ])->json();

            $response['error_text'] = $this->getErrorMessage($response['result']);

            return $response;

        } catch (\Exception $e) {
            throw new \Exception('خطا در زیبال : ' . $e->getMessage());
        }
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    public function verify($trackId)
    {
        try {

            $response = Http::withoutVerifying()->timeout(30)->post('https://gateway.zibal.ir/v1/verify', [
                'merchant' => $this->merchantId,
                'trackId' => $trackId,
            ])->json();

            $response['error_text'] = $this->getErrorMessage($response['result']);
            return $response;

        } catch (Exception $e) {
            throw new \Exception('خطا در زیبال : ' . $e->getMessage());
        }
    }

    // داخل کلاس ZibalService
    private function getErrorMessage(int $result): string
    {
        return match ($result) {
            100 => 'عملیات با موفقیت انجام شد.',
            102 => 'خطا در اتصال به درگاه (Merchant یافت نشد).',
            103 => 'درگاه پرداخت غیرفعال است.',
            104 => 'کد پذیرنده نامعتبر است.',
            105 => 'مبلغ باید بزرگتر از 1,000 ریال باشد.',
            106 => 'آدرس بازگشت (Callback) نامعتبر است.',
            113 => 'مبلغ تراکنش از سقف مجاز بیشتر است.',
            201 => 'این تراکنش قبلاً تأیید شده است.',
            202 => 'سفارش پرداخت نشده یا ناموفق بوده است.',
            203 => 'شناسه پیگیری (TrackId) نامعتبر است.',
            default => 'خطای نامشخص در درگاه زیبال (کد: ' . $result . ')',
        };
    }

}
