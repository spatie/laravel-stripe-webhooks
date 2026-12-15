<?php

namespace Spatie\StripeWebhooks\Tests;

use Spatie\WebhookClient\Models\WebhookCall;

class CustomWebhookCall extends WebhookCall
{
    protected $table = 'custom_webhook_calls';
}
