<?php

declare(strict_types=1);

namespace VexPay\Laravel\Events\Webhooks;

use VexPay\Laravel\Events\VexPayWebhookEvent;

/**
 * `payment.refund_updated` — a refund request changed status (approved, declined, sent, failed). `$this->webhook->data` carries `refundRequestId`, `paymentId`, `status`,
 * `paidVesAmount`, `bankFeesVesAmount`, `refundVesAmount` and the masked `destinations`.
 */
final class PaymentRefundUpdated extends VexPayWebhookEvent
{
    public function paymentId(): string
    {
        return (string) ($this->webhook->data['paymentId'] ?? '');
    }

    public function refundRequestId(): string
    {
        return (string) ($this->webhook->data['refundRequestId'] ?? '');
    }

    public function status(): string
    {
        return (string) ($this->webhook->data['status'] ?? '');
    }
}
