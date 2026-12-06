<?php

use App\Models\PaymentSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();

            // M-Pesa (Safaricom Daraja)
            $table->boolean('mpesa_enabled')->default(true);
            $table->string('mpesa_env')->default('sandbox');                       // sandbox | production
            $table->string('mpesa_transaction_type')->default('CustomerPayBillOnline');
            $table->string('mpesa_shortcode')->nullable();                         // Paybill, or Store number for a Till
            $table->string('mpesa_party_b')->nullable();                           // Till number
            $table->text('mpesa_consumer_key')->nullable();                       // encrypted
            $table->text('mpesa_consumer_secret')->nullable();                     // encrypted
            $table->text('mpesa_passkey')->nullable();                             // encrypted
            $table->string('mpesa_callback_secret')->nullable();
            $table->string('mpesa_callback_url')->nullable();

            // Card payments (Stripe)
            $table->boolean('stripe_enabled')->default(false);
            $table->string('stripe_currency')->default('kes');
            $table->text('stripe_secret_key')->nullable();                         // encrypted
            $table->text('stripe_webhook_secret')->nullable();                     // encrypted

            // Pay on delivery
            $table->boolean('cod_enabled')->default(false);

            $table->timestamps();
        });

        // start from whatever is already in .env, so nothing breaks
        PaymentSetting::create([
            'mpesa_enabled'          => true,
            'mpesa_env'              => config('mpesa.env', 'sandbox'),
            'mpesa_transaction_type' => config('mpesa.transaction_type', 'CustomerPayBillOnline'),
            'mpesa_shortcode'        => config('mpesa.shortcode'),
            'mpesa_party_b'          => config('mpesa.party_b'),
            'mpesa_consumer_key'     => config('mpesa.consumer_key'),
            'mpesa_consumer_secret'  => config('mpesa.consumer_secret'),
            'mpesa_passkey'          => config('mpesa.passkey'),
            'mpesa_callback_secret'  => config('mpesa.callback_secret') ?: Str::random(40),
            'mpesa_callback_url'     => config('mpesa.callback_url'),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};