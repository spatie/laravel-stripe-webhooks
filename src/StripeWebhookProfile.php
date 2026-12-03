<?php

namespace Spatie\StripeWebhooks;

use Illuminate\Http\Request;
use Spatie\WebhookClient\Models\WebhookCall;
use Spatie\WebhookClient\WebhookProfile\WebhookProfile;

class StripeWebhookProfile implements WebhookProfile
{
    public function shouldProcess(Request $request): bool
    {
        $modelClass = config('stripe-webhooks.model') ?? WebhookCall::class;

        return ! $modelClass::where('name', 'stripe')->where('payload->id', $request->input('id'))->exists();
    }
}
