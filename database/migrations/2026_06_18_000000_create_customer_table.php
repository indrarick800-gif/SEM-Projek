<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('customer')) {
            return;
        }

        Schema::create('customer', function (Blueprint $table) {
            $table->id('userID');
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('email')->unique();
            $table->string('phoneNum', 20);
            $table->string('role');
            $table->string('status')->default('Active');
            $table->timestamp('lastLogin')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer');
    }
};
