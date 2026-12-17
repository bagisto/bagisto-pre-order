<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Records when the customer was told their pre-ordered item had arrived. The auto-cancel
     * window counts from that moment, and it needs a column of its own: measuring it from
     * `updated_at` meant the daily reminder, which touches the row, pushed the deadline
     * forward every time it ran, so an unpaid balance was never cancelled.
     */
    public function up(): void
    {
        if (Schema::hasColumn('pre_order_items', 'notified_at')) {
            return;
        }

        Schema::table('pre_order_items', function (Blueprint $table) {
            $table->timestamp('notified_at')->nullable()->after('email_sent');
        });

        /* Rows notified before this migration keep their existing timing. */
        DB::table('pre_order_items')
            ->where('email_sent', 1)
            ->whereNull('notified_at')
            ->update(['notified_at' => DB::raw(DB::getTablePrefix().'pre_order_items.updated_at')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('pre_order_items', 'notified_at')) {
            return;
        }

        Schema::table('pre_order_items', function (Blueprint $table) {
            $table->dropColumn('notified_at');
        });
    }
};
