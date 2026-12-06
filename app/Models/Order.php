<?php

namespace App\Models;

use App\Observers\OrderObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([OrderObserver::class])]
class Order extends Model
{
    protected $guarded = [];

    /** The normal journey of an order. */
    public const FLOW = ['new', 'confirmed', 'preparing', 'out_for_delivery', 'delivered'];

    public const STATUS_LABELS = [
        'new'              => 'New',
        'confirmed'        => 'Confirmed',
        'preparing'        => 'Preparing',
        'out_for_delivery' => 'Out for delivery',
        'delivered'        => 'Delivered',
        'cancelled'        => 'Cancelled',
    ];

    public const PAYMENT_LABELS = [
        'pending' => 'Pending',
        'paid'    => 'Paid',
        'failed'  => 'Failed',
    ];

    protected function casts(): array
    {
        return [
            'payment_requested_at' => 'datetime',
            'paid_at'              => 'datetime',
            'delivered_at'         => 'datetime',
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /** The next step in the journey, or null when finished / cancelled. */
    public function nextStatus(): ?string
    {
        $i = array_search($this->order_status, self::FLOW, true);

        return ($i === false || ! isset(self::FLOW[$i + 1])) ? null : self::FLOW[$i + 1];
    }
}