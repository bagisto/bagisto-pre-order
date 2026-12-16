<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Older versions of this package added `use_in_flat` to the core attributes table for
     * the product flat table, which Bagisto dropped in 2.x. Nothing in the package or in
     * core reads the column any more, so installs that ran that migration get it removed.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('attributes', 'use_in_flat')) {
            return;
        }

        Schema::table('attributes', function (Blueprint $table) {
            $table->dropColumn('use_in_flat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('attributes', 'use_in_flat')) {
            return;
        }

        Schema::table('attributes', function (Blueprint $table) {
            $table->integer('use_in_flat')->nullable()->after('updated_at');
        });
    }
};
