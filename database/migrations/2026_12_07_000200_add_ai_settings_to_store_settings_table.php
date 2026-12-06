<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('store_settings', 'ai_enabled')) {
                $table->boolean('ai_enabled')->default(false);
            }
            if (! Schema::hasColumn('store_settings', 'ai_api_key')) {
                $table->text('ai_api_key')->nullable(); // encrypted
            }
        });
    }

    public function down(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            foreach (['ai_enabled', 'ai_api_key'] as $col) {
                if (Schema::hasColumn('store_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};