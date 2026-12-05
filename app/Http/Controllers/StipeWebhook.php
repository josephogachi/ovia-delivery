<?php

namespace App\Http\Controllers;

use App\Services\StripeService;
use Illuminate\Http\Request;

class StripeWebhookController extends Controller
{
    public function handle(Request $request, StripeService $stripe)
    {
        $payload = $request->getContent();

        if (! $stripe->verifySignature($payload, $request->header('Stripe-Signature'))) {
            return response('Invalid signature', 400);
        }

        $stripe->handleEvent((array) json_decode($payload, true));

        return response('ok', 200);
    }
}