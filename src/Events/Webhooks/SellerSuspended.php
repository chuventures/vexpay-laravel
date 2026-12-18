<?php

declare(strict_types=1);

namespace VexPay\Laravel\Events\Webhooks;

use VexPay\Laravel\Events\VexPayWebhookEvent;

/** `seller.suspended` (partners: a seller you referred) */
final class SellerSuspended extends VexPayWebhookEvent
{
}
