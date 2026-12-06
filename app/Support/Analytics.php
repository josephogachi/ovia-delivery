<?php

namespace App\Support;

use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * All the numbers behind the admin dashboard, in one place.
 * Dates use the application timezone (set APP_TIMEZONE=Africa/Nairobi in .env).
 */
class Analytics
{
    public const RANGES = [
        'today' => 'Today',
        '7d'    => 'Last 7 days',
        '30d'   => 'Last 30 days',
        'month' => 'This month',
        '90d'   => 'Last 90 days',
    ];

    public const ACTIVE = ['new', 'confirmed', 'preparing', 'out_for_delivery'];

    private static array $memo = [];

    /* ---------------------------------------------------------------- ranges */

    public static function range(?string $key): array
    {
        $key = array_key_exists((string) $key, self::RANGES) ? $key : '7d';
        $now = now();

        [$start, $prevStart] = match ($key) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->startOfDay()->subDay()],
            '30d'   => [$now->copy()->subDays(29)->startOfDay(), $now->copy()->subDays(29)->startOfDay()->subDays(30)],
            '90d'   => [$now->copy()->subDays(89)->startOfDay(), $now->copy()->subDays(89)->startOfDay()->subDays(90)],
            'month' => [$now->copy()->startOfMonth(), $now->copy()->startOfMonth()->subMonthNoOverflow()],
            default => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->subDays(6)->startOfDay()->subDays(7)],
        };

        $seconds = $now->getTimestamp() - $start->getTimestamp();

        return [
            'key'       => $key,
            'label'     => self::RANGES[$key],
            'start'     => $start,
            'end'       => $now->copy(),
            'prevStart' => $prevStart,
            'prevEnd'   => $prevStart->copy()->addSeconds($seconds),
        ];
    }

    /* ----------------------------------------------------------------- data */

    /** Orders placed in the window (all statuses). */
    protected static function orders(Carbon $s, Carbon $e): Collection
    {
        $k = 'o' . $s->getTimestamp() . '-' . $e->getTimestamp();

        return self::$memo[$k] ??= Order::whereBetween('created_at', [$s, $e])
            ->get(['id', 'customer_id', 'total_amount', 'order_status', 'payment_status', 'payment_method', 'created_at', 'paid_at', 'delivered_at']);
    }

    /** Orders that were paid in the window. */
    protected static function paid(Carbon $s, Carbon $e): Collection
    {
        $k = 'p' . $s->getTimestamp() . '-' . $e->getTimestamp();

        return self::$memo[$k] ??= Order::where('payment_status', 'paid')->whereBetween('paid_at', [$s, $e])
            ->get(['id', 'total_amount', 'paid_at']);
    }

    protected static function avgDelivery(Carbon $s, Carbon $e): ?float
    {
        $rows = Order::whereNotNull('delivered_at')->whereBetween('delivered_at', [$s, $e])->get(['created_at', 'delivered_at']);

        if ($rows->isEmpty()) {
            return null;
        }

        return round($rows->avg(fn ($o) => abs($o->created_at->diffInMinutes($o->delivered_at))), 0);
    }

    protected static function snapshot(Carbon $s, Carbon $e): array
    {
        $orders  = self::orders($s, $e)->where('order_status', '!=', 'cancelled');
        $paid    = self::paid($s, $e);
        $revenue = (float) $paid->sum('total_amount');

        return [
            'orders'    => $orders->count(),
            'revenue'   => $revenue,
            'aov'       => $paid->count() ? $revenue / $paid->count() : 0.0,
            'customers' => Customer::whereBetween('created_at', [$s, $e])->count(),
            'delivery'  => self::avgDelivery($s, $e),
        ];
    }

    public static function pct(float|int|null $now, float|int|null $prev): ?float
    {
        if (! $prev) {
            return $now ? null : 0.0;
        }

        return round((($now - $prev) / $prev) * 100, 1);
    }

    /** Totals for the window, the window before it, and the change between them. */
    public static function metrics(array $r): array
    {
        $cur  = self::snapshot($r['start'], $r['end']);
        $prev = self::snapshot($r['prevStart'], $r['prevEnd']);

        return [
            'cur'    => $cur,
            'prev'   => $prev,
            'change' => [
                'orders'    => self::pct($cur['orders'], $prev['orders']),
                'revenue'   => self::pct($cur['revenue'], $prev['revenue']),
                'aov'       => self::pct($cur['aov'], $prev['aov']),
                'customers' => self::pct($cur['customers'], $prev['customers']),
            ],
        ];
    }

    /** Revenue and orders over time (per hour for "Today", per day otherwise). */
    public static function series(array $r): array
    {
        $orders = self::orders($r['start'], $r['end'])->where('order_status', '!=', 'cancelled');
        $paid   = self::paid($r['start'], $r['end']);

        $labels = $revenue = $counts = [];

        if ($r['key'] === 'today') {
            $byOrders = $orders->groupBy(fn ($o) => $o->created_at->hour);
            $byPaid   = $paid->groupBy(fn ($o) => $o->paid_at->hour);

            for ($h = 0; $h <= (int) $r['end']->format('G'); $h++) {
                $labels[]  = Carbon::createFromTime($h)->format('g A');
                $counts[]  = $byOrders->get($h, collect())->count();
                $revenue[] = (float) $byPaid->get($h, collect())->sum('total_amount');
            }

            return compact('labels', 'revenue', 'counts');
        }

        $byOrders = $orders->groupBy(fn ($o) => $o->created_at->format('Y-m-d'));
        $byPaid   = $paid->groupBy(fn ($o) => $o->paid_at->format('Y-m-d'));
        $format   = $r['start']->diffInDays($r['end']) > 14 ? 'd M' : 'D d';

        for ($d = $r['start']->copy()->startOfDay(); $d <= $r['end']; $d->addDay()) {
            $day       = $d->format('Y-m-d');
            $labels[]  = $d->format($format);
            $counts[]  = $byOrders->get($day, collect())->count();
            $revenue[] = (float) $byPaid->get($day, collect())->sum('total_amount');
        }

        return compact('labels', 'revenue', 'counts');
    }

    /** Orders per hour of the day (0-23). */
    public static function byHour(array $r): array
    {
        $hours = array_fill(0, 24, 0);

        foreach (self::orders($r['start'], $r['end'])->where('order_status', '!=', 'cancelled') as $o) {
            $hours[$o->created_at->hour]++;
        }

        return $hours;
    }

    public static function statusCounts(array $r): array
    {
        return self::orders($r['start'], $r['end'])->countBy('order_status')->all();
    }

    public static function paymentMix(array $r): array
    {
        return self::orders($r['start'], $r['end'])->where('order_status', '!=', 'cancelled')->countBy('payment_method')->all();
    }

    /** Most ordered dishes: [['name' => ..., 'sold' => ...], ...] */
    public static function topDishes(array $r, int $limit = 5): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.created_at', [$r['start'], $r['end']])
            ->where('orders.order_status', '!=', 'cancelled')
            ->selectRaw('order_items.menu_item_id, SUM(order_items.quantity) as sold')
            ->groupBy('order_items.menu_item_id')
            ->orderByDesc('sold')
            ->limit($limit)
            ->get();

        $names = MenuItem::whereIn('id', $rows->pluck('menu_item_id'))->pluck('name', 'id');

        return $rows->map(fn ($row) => ['name' => $names[$row->menu_item_id] ?? 'Removed dish', 'sold' => (int) $row->sold])->all();
    }

    /** Online payments (M-Pesa / card): how many worked and how many failed. */
    public static function paymentHealth(array $r): array
    {
        $online = self::orders($r['start'], $r['end'])
            ->where('order_status', '!=', 'cancelled')
            ->whereIn('payment_method', ['mpesa', 'stripe']);

        $failed = $online->where('payment_status', 'failed')->count();
        $paid   = $online->where('payment_status', 'paid')->count();

        return ['total' => $online->count(), 'failed' => $failed, 'paid' => $paid, 'rate' => $online->count() ? round($failed / $online->count() * 100) : 0];
    }

    /** Typical orders for today's weekday (last 4 weeks) and how many so far. */
    public static function forecastToday(): ?array
    {
        $totals = [];
        for ($w = 1; $w <= 4; $w++) {
            $d        = now()->subWeeks($w)->startOfDay();
            $totals[] = Order::whereBetween('created_at', [$d, $d->copy()->endOfDay()])->where('order_status', '!=', 'cancelled')->count();
        }

        $avg = array_sum($totals) / 4;
        if ($avg < 1) {
            return null;
        }

        return [
            'day'      => now()->format('l'),
            'expected' => (int) round($avg),
            'sofar'    => Order::whereBetween('created_at', [now()->startOfDay(), now()])->where('order_status', '!=', 'cancelled')->count(),
        ];
    }

    /** Orders that have waited too long (not yet out for delivery). */
    public static function lateOrders(int $minutes = 30): int
    {
        return Order::whereIn('order_status', ['new', 'confirmed', 'preparing'])->where('created_at', '<', now()->subMinutes($minutes))->count();
    }

    /** Online orders still unpaid after an hour. */
    public static function stuckPayments(int $minutes = 60): int
    {
        return Order::where('payment_status', 'pending')->where('payment_method', '!=', 'cod')
            ->where('order_status', '!=', 'cancelled')->where('created_at', '<', now()->subMinutes($minutes))->count();
    }

    /* -------------------------------------------------------------- insights */

    /** Plain-language findings, worked out from the numbers (no outside service involved). */
    public static function insights(array $r): array
    {
        $m  = self::metrics($r);
        $out = [];

        // revenue / orders trend
        $c = $m['change']['revenue'] ?? null;
        if ($m['cur']['orders'] === 0) {
            $out[] = ['tone' => 'info', 'icon' => 'heroicon-o-information-circle', 'title' => 'No orders yet', 'text' => 'There are no orders in this period.'];
        } elseif ($c === null) {
            $out[] = ['tone' => 'good', 'icon' => 'heroicon-o-arrow-trending-up', 'title' => 'New revenue', 'text' => 'Ksh. ' . number_format($m['cur']['revenue'], 0) . ' paid in this period, with nothing to compare to before it.'];
        } elseif ($c >= 10) {
            $out[] = ['tone' => 'good', 'icon' => 'heroicon-o-arrow-trending-up', 'title' => "Revenue is up {$c}%", 'text' => 'Compared with the period before. Ksh. ' . number_format($m['cur']['revenue'], 0) . ' paid.'];
        } elseif ($c <= -10) {
            $out[] = ['tone' => 'warn', 'icon' => 'heroicon-o-arrow-trending-down', 'title' => 'Revenue is down ' . abs($c) . '%', 'text' => 'Compared with the period before. Consider an offer or a reminder to customers.'];
        } else {
            $out[] = ['tone' => 'info', 'icon' => 'heroicon-o-minus', 'title' => 'Revenue is steady', 'text' => 'About the same as the period before (' . ($c >= 0 ? '+' : '') . $c . '%).'];
        }

        // peak time
        $hours = self::byHour($r);
        $total = array_sum($hours);
        if ($total >= 5) {
            $peak  = array_search(max($hours), $hours, true);
            $share = round(max($hours) / $total * 100);
            $out[] = ['tone' => 'info', 'icon' => 'heroicon-o-clock', 'title' => 'Busiest hour: ' . Carbon::createFromTime($peak)->format('g A') . ' - ' . Carbon::createFromTime(($peak + 1) % 24)->format('g A'), 'text' => "{$share}% of orders arrive in this hour. Make sure the kitchen and riders are ready."];
        }

        // best seller
        if ($top = self::topDishes($r, 1)) {
            $out[] = ['tone' => 'good', 'icon' => 'heroicon-o-star', 'title' => 'Best seller: ' . $top[0]['name'], 'text' => $top[0]['sold'] . ' sold in this period.'];
        }

        // delivery speed
        if ($m['cur']['delivery'] !== null) {
            $d = (int) $m['cur']['delivery'];
            $out[] = $d > 30
                ? ['tone' => 'warn', 'icon' => 'heroicon-o-truck', 'title' => "Average delivery: {$d} min", 'text' => 'This is above the 30 minutes promised on the website.']
                : ['tone' => 'good', 'icon' => 'heroicon-o-truck', 'title' => "Average delivery: {$d} min", 'text' => 'Within the 30 minutes promised on the website.'];
        }

        // payments
        $pay = self::paymentHealth($r);
        if ($pay['total'] >= 5) {
            $out[] = ($pay['rate'] >= 10 && $pay['failed'] >= 3)
                ? ['tone' => 'warn', 'icon' => 'heroicon-o-credit-card', 'title' => "{$pay['failed']} of {$pay['total']} online payments failed", 'text' => 'That is ' . $pay['rate'] . '%. Check the M-Pesa and card settings, or call those customers.']
                : ['tone' => 'good', 'icon' => 'heroicon-o-credit-card', 'title' => 'Payments are healthy', 'text' => ($pay['total'] - $pay['failed']) . ' of ' . $pay['total'] . ' online payments worked.'];
        }

        // things that need action now
        if (($late = self::lateOrders()) > 0) {
            $out[] = ['tone' => 'warn', 'icon' => 'heroicon-o-exclamation-triangle', 'title' => "{$late} order" . ($late > 1 ? 's are' : ' is') . ' running late', 'text' => 'Waiting more than 30 minutes without going out for delivery.'];
        }
        if (($stuck = self::stuckPayments()) > 0) {
            $out[] = ['tone' => 'warn', 'icon' => 'heroicon-o-banknotes', 'title' => "{$stuck} unpaid order" . ($stuck > 1 ? 's' : ''), 'text' => 'Still unpaid after an hour. Follow up with the customer or cancel.'];
        }

        // today's outlook
        if ($f = self::forecastToday()) {
            $out[] = ['tone' => 'info', 'icon' => 'heroicon-o-calendar-days', 'title' => "Today's outlook: about {$f['expected']} orders", 'text' => "A typical {$f['day']} over the last 4 weeks. {$f['sofar']} so far today."];
        }

        return $out;
    }

    /** The numbers sent to the AI assistant: totals only, never names, phones or addresses. */
    public static function summaryPayload(array $r): array
    {
        $m     = self::metrics($r);
        $hours = self::byHour($r);
        arsort($hours);

        return [
            'period'              => $r['label'],
            'currency'            => 'KES',
            'revenue'             => $m['cur']['revenue'],
            'revenue_change_pct'  => $m['change']['revenue'],
            'orders'              => $m['cur']['orders'],
            'orders_change_pct'   => $m['change']['orders'],
            'average_order_value' => round($m['cur']['aov']),
            'new_customers'       => $m['cur']['customers'],
            'average_delivery_minutes' => $m['cur']['delivery'],
            'busiest_hours'       => collect($hours)->take(3)->map(fn ($n, $h) => ['hour' => Carbon::createFromTime($h)->format('g A'), 'orders' => $n])->values()->all(),
            'top_dishes'          => self::topDishes($r, 5),
            'orders_by_status'    => self::statusCounts($r),
            'payment_methods'     => self::paymentMix($r),
            'online_payments'     => self::paymentHealth($r),
            'orders_running_late' => self::lateOrders(),
            'unpaid_over_1h'      => self::stuckPayments(),
        ];
    }
}