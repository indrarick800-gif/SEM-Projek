<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('notification')) {
            return;
        }

        Schema::create('notification', function (Blueprint $table) {
            $table->increments('notificationID');
            $table->unsignedInteger('supplierID');
            $table->unsignedInteger('userID')->nullable();
            $table->string('type', 30)->nullable();
            $table->text('content')->nullable();
            $table->string('status', 30)->default('Unread');
            $table->dateTime('createdAt')->useCurrent();

            $table->foreign('supplierID')->references('supplierID')->on('supplier')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('userID')->references('userID')->on('customer')->cascadeOnUpdate()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification');
    }
};
