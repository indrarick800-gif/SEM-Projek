<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_orders', function (Blueprint $table) {
            $table->id('delivery_order_id');
            $table->string('do_number')->unique();
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->text('delivery_address');
            $table->date('delivery_date');
            $table->enum('priority', ['Low', 'Normal', 'High'])->default('Normal');
            $table->enum('order_status', ['Pending', 'Assigned', 'Delivering', 'Completed', 'Cancelled'])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_orders');
    }
};