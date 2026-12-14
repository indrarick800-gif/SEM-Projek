<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('apilog')) {
            return;
        }

        Schema::create('apilog', function (Blueprint $table) {
            $table->increments('logID');
            $table->integer('supplierID')->nullable()->index();
            $table->string('apiAction');
            $table->string('apiStatus', 50);
            $table->text('errorMessage')->nullable();
            $table->text('apiDetails')->nullable();
            $table->dateTime('timestamp')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apilog');
    }
};
