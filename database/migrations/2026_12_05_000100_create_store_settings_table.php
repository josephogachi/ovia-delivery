<?php

use App\Models\StoreSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('accepting_orders')->default(true);   // master switch: off = closed whatever the hours say
            $table->json('hours')->nullable();                    // opening hours for each day
            $table->unsignedSmallInteger('order_cutoff_minutes')->default(0); // stop taking orders this long before closing
            $table->string('closed_message')->nullable();
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('free_delivery_above', 10, 2)->nullable();
            $table->timestamps();
        });

        // one row, open every day 08:00 - 22:00, no delivery fee: change it in the admin
        StoreSetting::create(['hours' => StoreSetting::DEFAULT_HOURS]);
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};