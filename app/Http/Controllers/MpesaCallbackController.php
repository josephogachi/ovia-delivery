<?php

namespace App\Http\Controllers;

use App\Services\MpesaService;
use Illuminate\Http\Request;

class MpesaCallbackController extends Controller
{
    public function handle(Request $request, string $secret, MpesaService $mpesa)
    {
        $expected = (string) config('mpesa.callback_secret');
        abort_unless($expected !== '' && hash_equals($expected, $secret), 404);

        $mpesa->handleCallback((array) $request->input('Body.stkCallback', []));

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}