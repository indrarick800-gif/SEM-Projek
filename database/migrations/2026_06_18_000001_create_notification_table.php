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
            $table->id('notificationID');
            $table->unsignedBigInteger('supplierID');
            $table->unsignedBigInteger('userID')->nullable();
            $table->string('type');
            $table->text('content');
            $table->string('status')->default('Unread');
            $table->timestamp('createdAt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification');
    }
};
