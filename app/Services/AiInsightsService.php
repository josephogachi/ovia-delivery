<?php

namespace App\Services;

use App\Models\StoreSetting;
use App\Support\Analytics;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Asks Claude (Anthropic) to explain the sales numbers in plain language.
 * Only totals are sent (no customer names, phone numbers or addresses).
 */
class AiInsightsService
{
    public function enabled(): bool
    {
        $s = StoreSetting::current();

        return $s->ai_enabled && filled($s->ai_api_key);
    }

    public function summary(array $range): string
    {
        $key = StoreSetting::current()->ai_api_key;
        if (! $key) {
            throw new RuntimeException('No AI key saved');
        }

        $system = 'You are a business analyst for a small restaurant and food delivery business in Nairobi, Kenya. '
            . 'You receive sales totals as JSON. Write a short briefing for the owner in simple English: '
            . '1) two or three bullet points on what is happening, 2) one bullet on the biggest risk or problem, '
            . '3) exactly three specific actions to take this week. Use only the numbers given, never invent figures, '
            . 'and say so if there is too little data. Keep it under 170 words. Use markdown bullets and bold for key figures. Amounts are in Kenyan shillings (Ksh.).';

        $response = Http::withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.anthropic.com/v1/messages', [
                'model'      => config('ovia.ai_model', 'claude-sonnet-5-5'),
                'max_tokens' => 700,
                'system'     => $system,
                'messages'   => [['role' => 'user', 'content' => json_encode(Analytics::summaryPayload($range), JSON_UNESCAPED_UNICODE)]],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('AI request failed (' . $response->status() . ')');
        }

        $text = collect($response->json('content', []))->where('type', 'text')->pluck('text')->implode("\n");

        if (trim($text) === '') {
            throw new RuntimeException('The AI returned no text');
        }

        return trim($text);
    }
}