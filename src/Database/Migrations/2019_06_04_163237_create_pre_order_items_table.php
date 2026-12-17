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
        Schema::create('pre_order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->string('preorder_type');
            $table->double('preorder_percent')->default(0);
            $table->string('token');
            $table->string('status');
            $table->boolean('email_sent')->default(false);
            $table->double('paid_amount')->nullable();
            $table->double('base_paid_amount')->nullable();
            $table->double('base_remaining_amount')->nullable();

            $table->unsignedInteger('order_id');
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');

            $table->unsignedInteger('order_item_id');
            $table->foreign('order_item_id')
                ->references('id')
                ->on('order_items')
                ->onDelete('cascade');

            $table->unsignedInteger('payment_order_item_id')->nullable();
            $table->foreign('payment_order_item_id')
                ->references('id')
                ->on('order_items')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pre_order_items');
    }
};
