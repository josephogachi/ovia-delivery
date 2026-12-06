<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class StoreSetting extends Model
{
    protected $guarded = [];

    public const TIMEZONE = 'Africa/Nairobi';

    public const DAYS = [
        'mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 'thu' => 'Thursday',
        'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday',
    ];

    public const DEFAULT_HOURS = [
        ['key' => 'mon', 'label' => 'Monday',    'open' => true, 'from' => '08:00', 'to' => '22:00'],
        ['key' => 'tue', 'label' => 'Tuesday',   'open' => true, 'from' => '08:00', 'to' => '22:00'],
        ['key' => 'wed', 'label' => 'Wednesday', 'open' => true, 'from' => '08:00', 'to' => '22:00'],
        ['key' => 'thu', 'label' => 'Thursday',  'open' => true, 'from' => '08:00', 'to' => '22:00'],
        ['key' => 'fri', 'label' => 'Friday',    'open' => true, 'from' => '08:00', 'to' => '22:00'],
        ['key' => 'sat', 'label' => 'Saturday',  'open' => true, 'from' => '08:00', 'to' => '22:00'],
        ['key' => 'sun', 'label' => 'Sunday',    'open' => true, 'from' => '08:00', 'to' => '22:00'],
    ];

    protected function casts(): array
    {
        return [
            'accepting_orders'    => 'boolean',
            'ai_enabled'          => 'boolean',
            'ai_api_key'          => 'encrypted',
            'hours'               => 'array',
            'delivery_fee'        => 'float',
            'free_delivery_above' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('store_settings'));
    }

    /**
     * The one settings row, cached for a minute.
     * Only the plain column values are cached (not the model object), because Laravel 13
     * does not allow model objects to be read back from the cache.
     */
    public static function current(): self
    {
        $attributes = Cache::remember('store_settings', 60, function () {
            $row = static::first() ?? static::create(['hours' => self::DEFAULT_HOURS]);

            return $row->getAttributes();
        });

        return (new static)->newFromBuilder($attributes);
    }

    /** What the customer pays for delivery on an order of this size. */
    public function deliveryFeeFor(float $subtotal): float
    {
        if ($this->free_delivery_above !== null && $this->free_delivery_above > 0 && $subtotal >= $this->free_delivery_above) {
            return 0.0;
        }

        return (float) $this->delivery_fee;
    }

    /**
     * Are we taking orders right now?
     * Returns: open (bool), label (short text for the header), message (longer text when closed).
     */
    public static function status(): array
    {
        $s   = static::current();
        $now = Carbon::now(self::TIMEZONE);

        if (! $s->accepting_orders) {
            return [
                'open'    => false,
                'label'   => 'Temporarily closed',
                'message' => $s->closed_message ?: 'We are not taking orders right now. Please check again soon.',
            ];
        }

        $hours = collect($s->hours ?: self::DEFAULT_HOURS)->keyBy('key');

        // the opening window that starts on the given day (it may run past midnight)
        $window = function (Carbon $day) use ($hours) {
            $w = $hours->get(strtolower($day->format('D')));
            if (! $w || empty($w['open']) || empty($w['from']) || empty($w['to'])) {
                return null;
            }

            $start = $day->copy()->setTimeFromTimeString($w['from']);
            $end   = $day->copy()->setTimeFromTimeString($w['to']);
            if ($end <= $start) {
                $end->addDay();
            }

            return [$start, $end];
        };

        // are we inside yesterday's (late-night) or today's window?
        foreach ([$now->copy()->subDay(), $now->copy()] as $day) {
            $win = $window($day);
            if (! $win) {
                continue;
            }
            [$start, $end] = $win;

            if ($now >= $start && $now < $end) {
                $lastOrder = $end->copy()->subMinutes((int) $s->order_cutoff_minutes);

                if ($now < $lastOrder) {
                    return ['open' => true, 'label' => 'Open until ' . $end->format('g:i A'), 'message' => ''];
                }
                break; // inside the last-order cut-off
            }
        }

        // closed: find the next opening
        for ($i = 0; $i < 8; $i++) {
            $day = $now->copy()->addDays($i);
            $win = $window($day);

            if ($win && $win[0] > $now) {
                $start = $win[0];
                $when  = $start->isSameDay($now) ? 'at ' . $start->format('g:i A')
                    : ($start->isSameDay($now->copy()->addDay()) ? 'tomorrow at ' . $start->format('g:i A')
                    : 'on ' . $start->format('l') . ' at ' . $start->format('g:i A'));

                return [
                    'open'    => false,
                    'label'   => 'Closed - opens ' . ($start->isSameDay($now) ? $start->format('g:i A') : ($start->isSameDay($now->copy()->addDay()) ? 'tomorrow ' . $start->format('g:i A') : $start->format('D g:i A'))),
                    'message' => 'We are closed right now. We open ' . $when . '.',
                ];
            }
        }

        return ['open' => false, 'label' => 'Closed', 'message' => 'We are closed right now.'];
    }

    /** Opening hours for search engines. */
    public function schemaHours(): array
    {
        $out = [];

        foreach (collect($this->hours ?: self::DEFAULT_HOURS) as $w) {
            if (empty($w['open'])) {
                continue;
            }
            $out[] = [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => self::DAYS[$w['key']] ?? $w['label'],
                'opens'     => substr($w['from'], 0, 5),
                'closes'    => substr($w['to'], 0, 5),
            ];
        }

        return $out;
    }
}