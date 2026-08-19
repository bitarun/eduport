<?php

namespace App\DTOs;

readonly class PaymentResponseDTO
{
    public function __construct(
        public string $message,
        public ?string $refNum = null,
    )
    {
        //
    }

    public static function fromSuccessVerify($data): self
    {
        return new self(
            message: $data['message'],
            refNum: $data['refNumber'],
        );
    }
}
