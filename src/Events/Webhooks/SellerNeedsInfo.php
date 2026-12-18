<?php

declare(strict_types=1);

namespace VexPay\Laravel\Events\Webhooks;

use VexPay\Laravel\Events\VexPayWebhookEvent;

/** `seller.needs_info` (partners: a seller you referred) */
final class SellerNeedsInfo extends VexPayWebhookEvent
{
}
