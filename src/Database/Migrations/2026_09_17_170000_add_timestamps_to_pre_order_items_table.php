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
        Schema::table('pre_order_items', function (Blueprint $table) {
            /**
             * Nullable so the rows written before this migration stay valid; the admin grid
             * renders those as "N/A" until they are touched again.
             */
            $table->timestamp('created_at')->nullable();

            $table->timestamp('updated_at')->nullable();

            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pre_order_items', function (Blueprint $table) {
            $table->dropIndex(['created_at']);

            $table->dropColumn(['created_at', 'updated_at']);
        });
    }
};
