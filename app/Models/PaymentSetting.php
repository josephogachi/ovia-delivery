<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PaymentSetting extends Model
{
    protected $guarded = [];

    public const METHOD_LABELS = [
        'mpesa'  => 'M-Pesa',
        'stripe' => 'Card',
        'cod'    => 'Pay on delivery',
    ];

    public const METHOD_HINTS = [
        'mpesa'  => 'Pay from your phone',
        'stripe' => 'Visa or Mastercard',
        'cod'    => 'Pay when it arrives',
    ];

    protected function casts(): array
    {
        return [
            'mpesa_enabled'         => 'boolean',
            'stripe_enabled'        => 'boolean',
            'cod_enabled'           => 'boolean',
            // secrets are stored encrypted with the site's APP_KEY
            'mpesa_consumer_key'    => 'encrypted',
            'mpesa_consumer_secret' => 'encrypted',
            'mpesa_passkey'         => 'encrypted',
            'stripe_secret_key'     => 'encrypted',
            'stripe_webhook_secret' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('payment_settings'));
    }

    /** The one settings row. Only plain values are cached (Laravel 13 cannot read model objects back from the cache). */
    public static function current(): self
    {
        $attributes = Cache::remember('payment_settings', 60, function () {
            $row = static::first() ?? static::create([]);

            return $row->getAttributes();
        });

        return (new static)->newFromBuilder($attributes);
    }

    /** M-Pesa values: the admin settings first, the .env / config file as a fallback. */
    public function mpesaConfig(): array
    {
        return [
            'env'              => $this->mpesa_env ?: config('mpesa.env', 'sandbox'),
            'consumer_key'     => $this->mpesa_consumer_key ?: config('mpesa.consumer_key'),
            'consumer_secret'  => $this->mpesa_consumer_secret ?: config('mpesa.consumer_secret'),
            'shortcode'        => $this->mpesa_shortcode ?: config('mpesa.shortcode'),
            'party_b'          => $this->mpesa_party_b ?: config('mpesa.party_b'),
            'passkey'          => $this->mpesa_passkey ?: config('mpesa.passkey'),
            'transaction_type' => $this->mpesa_transaction_type ?: config('mpesa.transaction_type', 'CustomerPayBillOnline'),
            'callback_secret'  => $this->mpesa_callback_secret ?: config('mpesa.callback_secret'),
            'callback_url'     => $this->mpesa_callback_url ?: config('mpesa.callback_url'),
        ];
    }

    public function mpesaReady(): bool
    {
        $c = $this->mpesaConfig();

        return filled($c['consumer_key']) && filled($c['consumer_secret']) && filled($c['passkey']) && filled($c['shortcode']);
    }

    public function stripeReady(): bool
    {
        return filled($this->stripe_secret_key);
    }

    /** The methods a customer can choose right now: key => label. */
    public static function enabledMethods(): array
    {
        $s = static::current();
        $methods = [];

        // on a local computer M-Pesa stays available (with the "simulate" button) even without keys
        if ($s->mpesa_enabled && ($s->mpesaReady() || app()->isLocal())) {
            $methods['mpesa'] = self::METHOD_LABELS['mpesa'];
        }
        if ($s->stripe_enabled && $s->stripeReady()) {
            $methods['stripe'] = self::METHOD_LABELS['stripe'];
        }
        if ($s->cod_enabled) {
            $methods['cod'] = self::METHOD_LABELS['cod'];
        }

        return $methods;
    }
}