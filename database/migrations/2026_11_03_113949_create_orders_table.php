<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('customer_name');
        $table->string('customer_phone'); // Critical for M-Pesa push and rider contact
        $table->text('delivery_address');
        $table->decimal('total_amount', 10, 2);
        $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
        $table->string('mpesa_receipt')->nullable();
        $table->enum('order_status', ['new', 'processing', 'dispatched', 'delivered', 'cancelled'])->default('new');
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
