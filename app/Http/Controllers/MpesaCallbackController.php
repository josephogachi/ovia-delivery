<?php

namespace App\Http\Controllers;

use App\Models\PaymentSetting;
use App\Services\MpesaService;
use Illuminate\Http\Request;

class MpesaCallbackController extends Controller
{
    public function handle(Request $request, string $secret, MpesaService $mpesa)
    {
        $expected = (string) (PaymentSetting::current()->mpesaConfig()['callback_secret'] ?? '');
        abort_unless($expected !== '' && hash_equals($expected, $secret), 404);

        $mpesa->handleCallback((array) $request->input('Body.stkCallback', []));

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}