<?php

declare(strict_types=1);

namespace VexPay\Laravel\Events\Webhooks;

use VexPay\Laravel\Events\VexPayWebhookEvent;

/**
 * `payment.refund_requested` — a buyer asked for the bolívars of an unfinished Pago Móvil back; approve or decline it in the portal (Devoluciones). `$this->webhook->data` carries `refundRequestId`, `paymentId`, `status`,
 * `paidVesAmount`, `bankFeesVesAmount`, `refundVesAmount` and the masked `destinations`.
 */
final class PaymentRefundRequested extends VexPayWebhookEvent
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
