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
             * The token is the lookup key of the public complete-preorder/{token} route, so
             * it needs an index rather than a full table scan per hit, and uniqueness so two
             * pre-order items can never share one.
             */
            $table->unique('token');

            /**
             * Filtered by the admin pre-orders datagrid.
             */
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pre_order_items', function (Blueprint $table) {
            $table->dropUnique(['token']);

            $table->dropIndex(['status']);
        });
    }
};
