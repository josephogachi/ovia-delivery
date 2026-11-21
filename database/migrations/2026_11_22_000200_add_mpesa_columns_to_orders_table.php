<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'checkout_request_id')) {
                $table->string('checkout_request_id')->nullable()->index();
            }
            if (! Schema::hasColumn('orders', 'mpesa_receipt')) {
                $table->string('mpesa_receipt')->nullable();
            }
            if (! Schema::hasColumn('orders', 'mpesa_phone')) {
                $table->string('mpesa_phone')->nullable();
            }
            if (! Schema::hasColumn('orders', 'payment_note')) {
                $table->string('payment_note')->nullable();
            }
            if (! Schema::hasColumn('orders', 'payment_requested_at')) {
                $table->timestamp('payment_requested_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['checkout_request_id', 'mpesa_receipt', 'mpesa_phone', 'payment_note', 'payment_requested_at', 'paid_at'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};